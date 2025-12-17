<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;

use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;

use App\Models\feedback;

class FeedbackExport implements FromView, WithColumnWidths
{
    use Exportable;

    public function __construct($date = 'today', $to = 'today')
    {
        $this->date = $date;
        $this->to = $to;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 30,
            'C' => 30,
            'D' => 30,
            'E' => 30           
        ];
    }

    public function view(): View
    {
        if ($this->date != 'today') {
            $feedback = feedback::whereBetween('created_at', [date('Y-m-d', strtotime($this->date)), date('Y-m-d', strtotime($this->to.' + 1 days'))])->get();
        } else {
            $feedback = feedback::whereBetween('created_at', [date('Y-m-d', strtotime(' - 29 days')), date('Y-m-d', strtotime(' + 1 days'))])->get();
        }

        return view('export.feedback', [
            'feedback' => $feedback
        ]);
    }
}
