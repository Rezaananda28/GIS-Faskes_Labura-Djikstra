<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Routing extends Controller
{
    public function nearestNode()
    {
        $lat = $this->request->getPost('lat');
        $lng = $this->request->getPost('lng');

        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT fid, latitude, longitude,
            (
                6371 * acos(
                    cos(radians(?)) *
                    cos(radians(latitude)) *
                    cos(radians(longitude) - radians(?)) +
                    sin(radians(?)) *
                    sin(radians(latitude))
                )
            ) AS distance
            FROM nodes
            ORDER BY distance ASC
            LIMIT 1
        ", [$lat, $lng, $lat]);

        return $this->response->setJSON(
            $query->getRow()
        );
    }
}
