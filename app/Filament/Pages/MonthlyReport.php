<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Transaction;
use Illuminate\Support\Carbon;

class MonthlyReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static string $view = 'filament.pages.monthly-report';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $navigationLabel = 'Monthly Report';

    public ?string $month = null;

    public $transactions;
    public $stats;
    public $productSummary;

    public function mount()
    {
        $this->month = now()->format('Y-m');
        $this->loadData();
    }

    public function updated($field)
    {
        if ($field === 'month') {
            $this->loadData();
        }
    }

    public function loadData()
    {
        [$year, $month] = explode('-', $this->month);

        $this->transactions = Transaction::with('items.product')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->get();

        // Summary values
        $totalItems = 0;
        $productSummary = [];

        foreach ($this->transactions as $trx) {
            foreach ($trx->items as $item) {
                $totalItems += $item->quantity;

                // product summary
                $pid = $item->product_id;

                if (!isset($productSummary[$pid])) {
                    $productSummary[$pid] = [
                        'name' => $item->product->product_name,
                        'qty' => 0,
                        'subtotal' => 0,
                    ];
                }

                $productSummary[$pid]['qty'] += $item->quantity;
                $productSummary[$pid]['subtotal'] += ($item->quantity * $item->price);
            }
        }

        $this->stats = [
            'total_amount'       => $this->transactions->sum('total_amount'),
            'total_transactions' => $this->transactions->count(),
            'total_items'        => $totalItems,
        ];

        // convert to collection so Blade is easier
        $this->productSummary = collect($productSummary)->values();
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('month')
                ->label('Pilih Bulan')
                ->type('month')
                ->reactive()
                ->required(),
        ]);
    }
}
