<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    /**
     * Convertir un PDF avec LibreOffice pour le rendre compatible FPDI
     */
    private function convertToCompatiblePdf(string $inputPath): string
    {
        $outputDir = storage_path('app/tmp');
        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0777, true);
        }

        $command = 'soffice --headless --convert-to pdf --outdir ' . escapeshellarg($outputDir) . ' ' . escapeshellarg($inputPath);
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception('Erreur lors de la conversion avec LibreOffice.');
        }

        $convertedFile = $outputDir . '/' . pathinfo($inputPath, PATHINFO_FILENAME) . '.pdf';

        if (!file_exists($convertedFile)) {
            throw new \Exception('Fichier PDF converti introuvable.');
        }

        return $convertedFile;
    }

    // ✅ Modifier un PDF : ajouter du texte personnalisé
    public function edit(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:pdf',
        'items' => 'required|string', // JSON string
    ]);

    $items = json_decode($request->items, true);

    $pdf = new \setasign\Fpdi\Fpdi();
    $pageCount = $pdf->setSourceFile($request->file('file')->getPathname());

    for ($i = 1; $i <= $pageCount; $i++) {
        $tplIdx = $pdf->importPage($i);
        $size = $pdf->getTemplateSize($tplIdx);

        $pdf->addPage($size['orientation'], [$size['width'], $size['height']]);
        $pdf->useTemplate($tplIdx);

        foreach ($items as $item) {
            if (!isset($item['page']) || $item['page'] == $i) {
                // Vérifie si width/height sont envoyés (dimensions du canvas côté front)
                if (isset($item['width']) && isset($item['height'])) {
                    // Conversion pixels → mm
                    $xRatio = $size['width'] / $item['width'];
                    $yRatio = $size['height'] / $item['height'];
        
                    $x = $item['x'] * $xRatio;
                    $y = $size['height'] - ($item['y'] * $yRatio); // inversion Y
                } else {
                    // fallback si pas de width/height
                    $x = $item['x'];
                    $y = $item['y'];
                }
        
                // Police et couleur
                $fontSize = $item['size'] ?? 12;
                $pdf->SetFont('Helvetica', '', $fontSize);
                $color = $item['color'] ?? [0, 0, 0];
                $pdf->SetTextColor($color[0], $color[1], $color[2]);
        
                // Ajustement Y pour que le texte colle à la position cliquée
                $y = $y - ($fontSize / 2.5);
        
                // Écriture précise du texte
                $pdf->Text($x, $y, $item['text']);
            }
        }
        
    }

    $outputPath = storage_path("app/public/edited.pdf");
    $pdf->Output($outputPath, 'F');

    return response()->download($outputPath);
}



    // ✅ Fusionner plusieurs fichiers PDF
    public function merge(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|mimes:pdf'
        ]);

        $pdf = new Fpdi();

        foreach ($request->file('files') as $file) {
            $pageCount = $pdf->setSourceFile($file->getPathname());

            for ($i = 1; $i <= $pageCount; $i++) {
                $tplIdx = $pdf->importPage($i);
                $pdf->addPage();
                $pdf->useTemplate($tplIdx);
            }
        }

        $outputPath = storage_path('app/public/merged.pdf');
        $pdf->Output($outputPath, 'F');

        return response()->download($outputPath);
    }

    // ✅ Extraire une page précise
    public function extractPage(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf',
            'page' => 'required|integer|min:1'
        ]);

        $pdf = new Fpdi();
        $pageCount = $pdf->setSourceFile($request->file('file')->getPathname());

        if ($request->page > $pageCount) {
            return response()->json(['error' => 'Page non trouvée.'], 400);
        }

        $tplIdx = $pdf->importPage($request->page);
        $pdf->addPage();
        $pdf->useTemplate($tplIdx);

        $outputPath = storage_path("app/public/extracted_page_{$request->page}.pdf");
        $pdf->Output($outputPath, 'F');

        return response()->download($outputPath);
    }

    // ✅ Ajouter une signature (texte en bas de page)
    public function sign(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf',
            'signature' => 'required|string'
        ]);

        $pdf = new Fpdi();
        $pdf->setSourceFile($request->file('file')->getPathname());
        $tplIdx = $pdf->importPage(1);

        $pdf->addPage();
        $pdf->useTemplate($tplIdx);

        $pdf->SetFont('Arial');
        $pdf->SetXY(15, 280); // bas de page
        $pdf->Write(0, "Signé par : " . $request->signature);

        $outputPath = storage_path("app/public/signed.pdf");
        $pdf->Output($outputPath, 'F');

        return response()->download($outputPath);
    }

    // ✅ Supprimer un fichier PDF
    public function delete(Request $request)
    {
        $request->validate([
            'filename' => 'required|string'
        ]);

        $path = 'public/' . $request->filename;

        if (!Storage::exists($path)) {
            return response()->json(['error' => 'Fichier non trouvé.'], 404);
        }

        Storage::delete($path);
        return response()->json(['message' => 'Fichier supprimé avec succès.']);
    }
}
