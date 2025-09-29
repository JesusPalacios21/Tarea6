<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Dompdf\Dompdf;

class ReportesController extends BaseController
{
    // Mostrar formulario
    public function formulario()
    {
        return view('reportes/formulario');
    }

    // Generar el PDF
    public function superheroesPdf()
    {
        // Capturar datos del formulario
        $titulo = $this->request->getPost('titulo');
        $generos = $this->request->getPost('generos') ?? [];
        $limite = (int) $this->request->getPost('limite');

        // Validar límite
        if ($limite < 10)
            $limite = 10;
        if ($limite > 200)
            $limite = 200;

        // Construir consulta
        $db = db_connect();
        $builder = $db->table('superhero s')
            ->select('s.superhero_name, s.full_name, g.gender, p.publisher_name, r.race, s.height_cm, s.weight_kg')
            ->join('gender g', 's.gender_id = g.id', 'left')
            ->join('publisher p', 's.publisher_id = p.id', 'left')
            ->join('race r', 's.race_id = r.id', 'left');

        if (!empty($generos)) {
            $builder->whereIn('g.gender', $generos);
        }

        $builder->limit($limite);
        $heroes = $builder->get()->getResultArray();

        // Preparar HTML para PDF
        $html = view('reportes/pdf_superheroes', [
            'titulo' => $titulo,
            'heroes' => $heroes
        ]);

        // Generar PDF con Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("reporte_superheroes.pdf", ["Attachment" => false]);
    }

    public function publishers()
    {
        $db = db_connect();
        $publishers = $db->table('publisher')->get()->getResultArray();

        return view('reportes/publishers', [
            'publishers' => $publishers
        ]);
    }

    public function publishersData()
    {
        $selected = $this->request->getPost('publishers') ?? [];

        $db = db_connect();
        $data = [];

        foreach ($selected as $pubId) {
            $count = $db->table('superhero')
                ->where('publisher_id', $pubId)
                ->countAllResults();

            $publisher = $db->table('publisher')
                ->select('publisher_name')
                ->where('id', $pubId)
                ->get()
                ->getRowArray();

            $data[] = [
                'publisher' => $publisher['publisher_name'],
                'count' => $count
            ];
        }

        return $this->response->setJSON($data);
    }

    public function promedioPesoPorPublisherSeleccionados()
    {
        $publishers = $this->request->getPost('publishers') ?? [];

        if (empty($publishers)) {
            return $this->response->setJSON([]);
        }

        $db = db_connect();
        $builder = $db->table('superhero s')
            ->select('p.publisher_name, AVG(s.weight_kg) as promedio_peso')
            ->join('publisher p', 's.publisher_id = p.id', 'left')
            ->whereIn('p.id', $publishers)
            ->groupBy('p.publisher_name')
            ->orderBy('promedio_peso', 'DESC');

        $result = $builder->get()->getResultArray();

        return $this->response->setJSON($result);
    }
    public function promedioPesoView()
    {
        $db = db_connect();
        $publishers = $db->table('publisher')->get()->getResultArray();

        return view('reportes/promedio_peso', [
            'publishers' => $publishers
        ]);
    }


}
