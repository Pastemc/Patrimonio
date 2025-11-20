<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AssetsExport;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class ReportController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->withCount('assets')->get();
        $locations = Location::where('is_active', true)->withCount('assets')->get();
        
        $totalAssets = Asset::count();
        $totalValue = Asset::sum('current_value');
        
        return view('reports.index', compact('categories', 'locations', 'totalAssets', 'totalValue'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:general,category,location,status',
            'format' => 'required|in:pdf,excel,word',
            'category_id' => 'required_if:report_type,category',
            'location_id' => 'required_if:report_type,location',
            'status' => 'required_if:report_type,status',
        ]);

        $query = Asset::with(['category', 'location', 'supplier']);

        // Filtros según tipo de reporte
        switch ($request->report_type) {
            case 'category':
                $query->where('category_id', $request->category_id);
                $category = Category::find($request->category_id);
                $title = "Reporte de Activos - Categoría: {$category->name}";
                break;
            case 'location':
                $query->where('location_id', $request->location_id);
                $location = Location::find($request->location_id);
                $title = "Reporte de Activos - Ubicación: {$location->name}";
                break;
            case 'status':
                $query->where('status', $request->status);
                $title = "Reporte de Activos - Estado: {$request->status}";
                break;
            default:
                $title = "Reporte General de Activos";
        }

        $assets = $query->get();

        // Generar según formato
        switch ($request->format) {
            case 'pdf':
                return $this->generatePDF($assets, $title);
            case 'excel':
                return $this->generateExcel($assets, $title);
            case 'word':
                return $this->generateWord($assets, $title);
        }
    }

    private function generatePDF($assets, $title)
    {
        $totalValue = $assets->sum('current_value');
        
        $pdf = Pdf::loadView('reports.pdf', [
            'assets' => $assets,
            'title' => $title,
            'totalValue' => $totalValue,
            'date' => now()->format('d/m/Y H:i')
        ]);

        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('reporte-activos-' . now()->format('Y-m-d') . '.pdf');
    }

    private function generateExcel($assets, $title)
    {
        return Excel::download(new AssetsExport($assets, $title), 'reporte-activos-' . now()->format('Y-m-d') . '.xlsx');
    }

    private function generateWord($assets, $title)
    {
        $phpWord = new PhpWord();
        
        // Configuración del documento
        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginLeft' => 600,
            'marginRight' => 600,
            'marginTop' => 600,
            'marginBottom' => 600
        ]);

        // Título
        $section->addText('GERDAGRI', [
            'bold' => true,
            'size' => 18,
            'color' => '10b981'
        ], ['alignment' => 'center']);
        
        $section->addText($title, [
            'bold' => true,
            'size' => 14
        ], ['alignment' => 'center', 'spaceAfter' => 200]);

        $section->addText('Fecha: ' . now()->format('d/m/Y H:i'), [
            'size' => 10
        ], ['spaceAfter' => 300]);

        // Tabla
        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 80,
            'alignment' => \PhpOffice\PhpWord\SimpleType\JcTable::CENTER,
            'width' => 100 * 50
        ]);

        // Encabezados
        $table->addRow(400);
        $table->addCell(1500, ['bgColor' => '10b981'])->addText('Código', ['bold' => true, 'color' => 'FFFFFF']);
        $table->addCell(3000, ['bgColor' => '10b981'])->addText('Nombre', ['bold' => true, 'color' => 'FFFFFF']);
        $table->addCell(2000, ['bgColor' => '10b981'])->addText('Categoría', ['bold' => true, 'color' => 'FFFFFF']);
        $table->addCell(2000, ['bgColor' => '10b981'])->addText('Ubicación', ['bold' => true, 'color' => 'FFFFFF']);
        $table->addCell(1500, ['bgColor' => '10b981'])->addText('Estado', ['bold' => true, 'color' => 'FFFFFF']);
        $table->addCell(1500, ['bgColor' => '10b981'])->addText('Condición', ['bold' => true, 'color' => 'FFFFFF']);
        $table->addCell(2000, ['bgColor' => '10b981'])->addText('Valor (S/.)', ['bold' => true, 'color' => 'FFFFFF']);

        // Datos
        foreach ($assets as $asset) {
            $table->addRow();
            $table->addCell(1500)->addText($asset->code);
            $table->addCell(3000)->addText($asset->name);
            $table->addCell(2000)->addText($asset->category->name);
            $table->addCell(2000)->addText($asset->location->name);
            $table->addCell(1500)->addText($asset->status);
            $table->addCell(1500)->addText($asset->condition);
            $table->addCell(2000)->addText(number_format($asset->current_value, 2));
        }

        // Total
        $section->addTextBreak();
        $section->addText('Total de Activos: ' . $assets->count(), ['bold' => true, 'size' => 12]);
        $section->addText('Valor Total: S/. ' . number_format($assets->sum('current_value'), 2), ['bold' => true, 'size' => 12, 'color' => '10b981']);

        // Guardar
        $filename = 'reporte-activos-' . now()->format('Y-m-d') . '.docx';
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        
        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($temp_file);

        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
    }

    public function generateByCategory($categoryId, $format)
    {
        $category = Category::findOrFail($categoryId);
        $assets = Asset::with(['category', 'location', 'supplier'])
            ->where('category_id', $categoryId)
            ->get();
        
        $title = "Reporte de Activos - Categoría: {$category->name}";

        switch ($format) {
            case 'pdf':
                return $this->generatePDF($assets, $title);
            case 'excel':
                return $this->generateExcel($assets, $title);
            case 'word':
                return $this->generateWord($assets, $title);
        }
    }
}