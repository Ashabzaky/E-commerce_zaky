<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;

class OrderController extends Controller
{
    public function downloadPdf($id)
    {
        $order = Auth::user()->orders()->with('items')->findOrFail($id);
        
        // Render view to HTML
        $html = view('order-invoice-pdf', compact('order'))->render();
        
        // Create Dompdf instance
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Generate filename
        $filename = 'invoice-' . str_pad($order->id, 6, '0', STR_PAD_LEFT) . '.pdf';
        
        // Stream PDF for download
        return response()->streamDownload(function() use ($dompdf) {
            echo $dompdf->output();
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
