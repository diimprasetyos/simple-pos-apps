<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Transaction;
use Illuminate\Support\Carbon;

class DailyReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.daily-report';

    protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Daily Report';

    public ?string $date = null;
    public $transactions;
    public $stats;

    public function mount()
    {
        $this->date = now()->format('Y-m-d');
        $this->loadData();
    }

    public function updated($field)
    {
        if ($field === 'date') {
            $this->loadData();
        }
    }

    public function loadData()
    {
        $date = Carbon::parse($this->date);

        $this->transactions = Transaction::with('items.product')
            ->whereDate('transaction_date', $date)
            ->get();

        $totalItems = 0;

        foreach ($this->transactions as $trx) {
            foreach ($trx->items as $item) {
                $totalItems += $item->quantity;
            }
        }

        $this->stats = [
            'total_amount'       => $this->transactions->sum('total_amount'),
            'total_transactions' => $this->transactions->count(),
            'total_items'        => $totalItems,
        ];
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\DatePicker::make('date')
                ->label('Tanggal')
                ->default(now())
                ->reactive()
                ->required()
        ]);
    }
}
