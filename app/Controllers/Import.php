<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Import extends Controller
{
    public function nodes()
    {
        $db = \Config\Database::connect();

        $json = file_get_contents(FCPATH . 'gis/node-labura.geojson');
        $data = json_decode($json, true);

        foreach ($data['features'] as $feature) {

            $fid = $feature['properties']['fid'];

            $coords = $feature['geometry']['coordinates'];

            $longitude = $coords[0];
            $latitude  = $coords[1];

            $db->table('nodes')->insert([
                'fid' => $fid,
                'latitude' => $latitude,
                'longitude' => $longitude
            ]);
        }

        echo "Import Nodes Berhasil ✅";
    }
}