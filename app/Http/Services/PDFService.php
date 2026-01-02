<?php

namespace App\Http\Services;

use App\Helpers\FileProcessingHelper;
use App\Helpers\ResponseMessage;
use App\Models\Category;
use App\Models\PDF;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

class PDFService
{
    public static function AddPDF(?UploadedFile $file): JsonResponse
    {
        $path = FileProcessingHelper::UploadFile($file, 'pdf');

        if (!$path) {
            return ResponseMessage::Send("You didn't provide an pdf", 400);
        }
        $postData = [
            'path' => 'storage/'.$path
        ];

        $pdfID = PDF::create($postData)->ID;

        return ResponseMessage::Send('OK', 201, ['ID' => $pdfID]);
    }

    public static function UpdatePDF(?UploadedFile $file, int $id): JsonResponse
    {
        $pdf = PDF::find($id);

        if (empty($pdf))
        {
            return ResponseMessage::Send("PDF not found", 404);
        }

        $path = FileProcessingHelper::UploadFile($file, 'pdf', $pdf->path);

        if ($path) $pdf->path = 'storage/'.$path;
        $pdf->save();

        return ResponseMessage::Send("OK", 201);
    }

    public static function DeletePDF(int $id): JsonResponse
    {
        $pdf = PDF::find($id);

        if (empty($pdf))
        {
            return ResponseMessage::Send("PDF not found", 404);
        }

        if (!empty(Property::where('ID_pdf', $id)))
        {
            return ResponseMessage::Send("You can't remove this pdf, while there are properties using it", 400);
        }

        if (!empty(Category::where('ID_pdf', $id)))
        {
            return ResponseMessage::Send("You can't remove this pdf, while there are categories using it", 400);
        }

        FileProcessingHelper::DeleteFile($pdf->path);
        $pdf->delete();
        return ResponseMessage::Send("OK");
    }
}
