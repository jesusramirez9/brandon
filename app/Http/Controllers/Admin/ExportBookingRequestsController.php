<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingRequest;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportBookingRequestsController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $status = $request->query('estado', 'todas');

        $query = BookingRequest::query()
            ->when(array_key_exists($status, BookingRequest::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest();

        $filename = 'solicitudes-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');

            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel lea UTF-8
            fputcsv($out, ['ID', 'Recibido', 'Nombre', 'Celular', 'Tipo', 'Paquete', 'Fecha evento', 'Lugar', 'Mensaje', 'Estado'], ';');

            $query->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        $row->id,
                        $row->created_at?->format('Y-m-d H:i'),
                        $row->name,
                        $row->phone,
                        $row->event_type,
                        $row->package,
                        $row->event_date?->format('Y-m-d'),
                        $row->location,
                        $row->message,
                        BookingRequest::STATUSES[$row->status] ?? $row->status,
                    ], ';');
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
