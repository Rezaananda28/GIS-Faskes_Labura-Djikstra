<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\FaskesModel;

class RoutingController extends Controller
{
    protected $faskesModel;

    public function __construct()
    {
        $this->faskesModel = new FaskesModel();
    }

    public function djikstra()
    {
        $input = $this->request->getJSON(true);

        if (!isset($input['lat']) || !isset($input['lng'])) {
            return $this->response->setJSON(['error' => 'Koordinat tidak ditemukan']);
        }

        $userLat = $input['lat'];
        $userLng = $input['lng'];

        // ===============================
        // LOAD GEOJSON JALAN
        // ===============================
        $geojson = json_decode(file_get_contents(FCPATH . 'gis/gis-jln_labura.geojson'), true);

        $nodes = [];
        $edges = [];
        $nodeId = 1;

        // Generate nodes & edges dari geojson
        foreach ($geojson['features'] as $feature) {
            $coords = $feature['geometry']['coordinates']; // [lng, lat]

            for ($i = 0; $i < count($coords); $i++) {
                $nodes[$nodeId] = [
                    'id' => $nodeId,
                    'lat' => $coords[$i][1],
                    'lng' => $coords[$i][0]
                ];

                if ($i > 0) {
                    $prev = $nodeId - 1;
                    $curr = $nodeId;
                    $distance = $this->calcDistance(
                        $coords[$i - 1][1],
                        $coords[$i - 1][0],
                        $coords[$i][1],
                        $coords[$i][0]
                    );

                    $edges[$prev][] = ['to' => $curr, 'distance' => $distance];
                    $edges[$curr][] = ['to' => $prev, 'distance' => $distance]; // bi-directional
                }

                $nodeId++;
            }
        }

        // ===============================
        // CARI NODE TERDEKAT DARI USER
        // ===============================
        $startNodeId = null;
        $minDist = PHP_INT_MAX;

        foreach ($nodes as $id => $n) {
            $d = $this->calcDistance($userLat, $userLng, $n['lat'], $n['lng']);
            if ($d < $minDist) {
                $minDist = $d;
                $startNodeId = $id;
            }
        }

        if (!$startNodeId) {
            return $this->response->setJSON(['error' => 'Node terdekat tidak ditemukan']);
        }

        // ===============================
        // CARI NODE TERDEKAT DARI SEMUA FASKES
        // ===============================
        $faskesList = $this->faskesModel->findAll();
        $nearestFaskes = null;
        $endNodeId = null;
        $minFaskesDist = PHP_INT_MAX;

        foreach ($faskesList as $f) {
            foreach ($nodes as $id => $n) {
                $d = $this->calcDistance($f['latitude'], $f['longitude'], $n['lat'], $n['lng']);
                if ($d < $minFaskesDist) {
                    $minFaskesDist = $d;
                    $nearestFaskes = $f;
                    $endNodeId = $id;
                }
            }
        }

        if (!$endNodeId) {
            return $this->response->setJSON(['error' => 'Faskes terdekat tidak ditemukan']);
        }

        // ===============================
        // RUN DIJKSTRA
        // ===============================
        $pathFids = $this->runDjikstra($edges, $startNodeId, $endNodeId);

        if (empty($pathFids)) {
            return $this->response->setJSON(['error' => 'Rute kosong']);
        }

        // ===============================
        // BUILD GEOJSON ROUTE
        // ===============================
        $route = [
            'type' => 'LineString',
            'coordinates' => []
        ];

        foreach ($pathFids as $fid) {
            $route['coordinates'][] = [
                $nodes[$fid]['lng'],
                $nodes[$fid]['lat']
            ];
        }

        return $this->response->setJSON([
            'route' => $route,
            'faskes' => $nearestFaskes
        ]);
    }

    // ===============================
    // HITUNG JARAK LAT-LNG (Haversine)
    // ===============================
    private function calcDistance($lat1, $lng1, $lat2, $lng2)
    {
        $R = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $R * $c;
    }

    // ===============================
    // DIJKSTRA
    // ===============================
    private function runDjikstra($graph, $start, $end)
    {
        $dist = [];
        $prev = [];
        $queue = [];

        foreach ($graph as $node => $edges) {
            $dist[$node] = PHP_INT_MAX;
            $prev[$node] = null;
            $queue[$node] = PHP_INT_MAX;
        }

        $dist[$start] = 0;
        $queue[$start] = 0;

        while (!empty($queue)) {
            // ambil node dengan distance terkecil
            $minNode = null;
            $minDist = PHP_INT_MAX;
            foreach ($queue as $node => $d) {
                if ($d < $minDist) {
                    $minDist = $d;
                    $minNode = $node;
                }
            }

            if ($minNode === null) break;

            unset($queue[$minNode]);

            if (!isset($graph[$minNode])) continue;

            foreach ($graph[$minNode] as $edge) {
                $alt = $dist[$minNode] + $edge['distance'];
                if ($alt < $dist[$edge['to']]) {
                    $dist[$edge['to']] = $alt;
                    $prev[$edge['to']] = $minNode;
                    if (isset($queue[$edge['to']])) {
                        $queue[$edge['to']] = $alt;
                    }
                }
            }
        }

        // BANGUN PATH
        $path = [];
        $u = $end;
        while ($u !== null) {
            array_unshift($path, $u);
            $u = $prev[$u] ?? null;
        }

        if ($path[0] != $start) return []; // rute tidak ditemukan

        return $path;
    }
}
