<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 0;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Informasi Invoice')
                            ->schema([
                                Forms\Components\TextInput::make('invoice_number')
                                    ->label('Nomor Invoice')
                                    ->default(fn () => Invoice::generateInvoiceNumber())
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),
                                Forms\Components\Select::make('customer_id')
                                    ->label('Pelanggan')
                                    ->relationship('customer', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('name')
                                            ->label('Nama')
                                            ->required(),
                                        Forms\Components\TextInput::make('email')
                                            ->label('Email')
                                            ->email(),
                                        Forms\Components\TextInput::make('phone')
                                            ->label('Telepon'),
                                    ]),
                                Forms\Components\DatePicker::make('invoice_date')
                                    ->label('Tanggal Invoice')
                                    ->default(now())
                                    ->required(),
                                Forms\Components\DatePicker::make('due_date')
                                    ->label('Jatuh Tempo')
                                    ->default(now()->addDays(30))
                                    ->required(),
                            ])->columns(2),

                        Forms\Components\Section::make('Item Invoice')
                            ->schema([
                                Forms\Components\Repeater::make('items')
                                    ->relationship()
                                    ->schema([
                                        Forms\Components\Select::make('product_id')
                                            ->label('Produk')
                                            ->options(Product::query()->where('is_active', true)->pluck('name', 'id'))
                                            ->searchable()
                                            ->preload()
                                            ->reactive()
                                            ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                                if ($state) {
                                                    $product = Product::find($state);
                                                    if ($product) {
                                                        $set('description', $product->name);
                                                        $set('unit_price', $product->price);
                                                        $set('unit', $product->unit);
                                                        $quantity = $get('quantity') ?: 1;
                                                        $set('amount', $product->price * $quantity);
                                                    }
                                                }
                                            })
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('description')
                                            ->label('Deskripsi')
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('quantity')
                                                    ->label('Jumlah (Qty)')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->required()
                                                    ->reactive()
                                                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                                        $unitPrice = $get('unit_price') ?: 0;
                                                        $set('amount', $unitPrice * $state);
                                                    }),
                                                Forms\Components\TextInput::make('unit')
                                                    ->label('Satuan')
                                                    ->default('pcs')
                                                    ->required(),
                                                Forms\Components\TextInput::make('unit_price')
                                                    ->label('Harga Satuan')
                                                    ->numeric()
                                                    ->prefix('Rp')
                                                    ->default(0)
                                                    ->required()
                                                    ->reactive()
                                                    ->afterStateUpdated(function (Get $get, Set $set, $state) {
                                                        $quantity = $get('quantity') ?: 1;
                                                        $set('amount', $state * $quantity);
                                                    }),
                                            ]),
                                        Forms\Components\TextInput::make('amount')
                                            ->label('Total')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->default(0)
                                            ->disabled()
                                            ->dehydrated()
                                            ->columnSpanFull(),
                                    ])
                                    ->defaultItems(1)
                                    ->addActionLabel('Tambah Item')
                                    ->reorderable()
                                    ->collapsible()
                                    ->cloneable(),
                            ]),
                    ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Status & Pembayaran')
                            ->schema([
                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'draft' => 'Draft',
                                        'sent' => 'Terkirim',
                                        'paid' => 'Lunas',
                                        'overdue' => 'Jatuh Tempo',
                                        'cancelled' => 'Dibatalkan',
                                    ])
                                    ->default('draft')
                                    ->required(),
                                Forms\Components\Select::make('payment_method_id')
                                    ->label('Metode Pembayaran')
                                    ->options(PaymentMethod::query()->where('is_active', true)->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload(),
                                Forms\Components\DatePicker::make('paid_at')
                                    ->label('Tanggal Bayar')
                                    ->visible(fn (Get $get) => $get('status') === 'paid'),
                            ]),

                        Forms\Components\Section::make('Pajak & Diskon')
                            ->schema([
                                Forms\Components\TextInput::make('tax_rate')
                                    ->label('Tarif Pajak (%)')
                                    ->numeric()
                                    ->suffix('%')
                                    ->default(11),
                                Forms\Components\TextInput::make('discount_amount')
                                    ->label('Diskon')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->default(0),
                            ]),

                        Forms\Components\Section::make('Catatan')
                            ->schema([
                                Forms\Components\Textarea::make('notes')
                                    ->label('Catatan')
                                    ->rows(3),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Invoice')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('invoice_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'sent' => 'Terkirim',
                        'paid' => 'Lunas',
                        'overdue' => 'Jatuh Tempo',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'sent' => 'info',
                        'paid' => 'success',
                        'overdue' => 'danger',
                        'cancelled' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'sent' => 'Terkirim',
                        'paid' => 'Lunas',
                        'overdue' => 'Jatuh Tempo',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Tables\Filters\SelectFilter::make('customer_id')
                    ->label('Pelanggan')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('status_draft')
                        ->label('Set Draft')
                        ->icon('heroicon-o-pencil')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->action(fn (Invoice $record) => $record->update(['status' => 'draft']))
                        ->visible(fn (Invoice $record) => $record->status !== 'draft'),
                    Tables\Actions\Action::make('status_sent')
                        ->label('Set Terkirim')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('info')
                        ->requiresConfirmation()
                        ->action(fn (Invoice $record) => $record->update(['status' => 'sent']))
                        ->visible(fn (Invoice $record) => $record->status !== 'sent'),
                    Tables\Actions\Action::make('status_paid')
                        ->label('Set Lunas')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (Invoice $record) {
                            $record->update([
                                'status' => 'paid',
                                'paid_at' => now(),
                            ]);
                        })
                        ->visible(fn (Invoice $record) => $record->status !== 'paid'),
                    Tables\Actions\Action::make('status_overdue')
                        ->label('Set Jatuh Tempo')
                        ->icon('heroicon-o-exclamation-triangle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Invoice $record) => $record->update(['status' => 'overdue']))
                        ->visible(fn (Invoice $record) => $record->status !== 'overdue'),
                    Tables\Actions\Action::make('status_cancelled')
                        ->label('Set Dibatalkan')
                        ->icon('heroicon-o-x-circle')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(fn (Invoice $record) => $record->update(['status' => 'cancelled']))
                        ->visible(fn (Invoice $record) => $record->status !== 'cancelled'),
                ])
                    ->label('Ubah Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->button(),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('pdf')
                        ->label('Download PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn (Invoice $record): string => route('invoice.pdf', $record))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('whatsapp')
                        ->label('Kirim via WhatsApp')
                        ->icon('heroicon-o-chat-bubble-left-ellipsis')
                        ->color('success')
                        ->url(fn (Invoice $record): string => self::generateWhatsAppUrl($record))
                        ->openUrlInNewTab(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('update_status')
                        ->label('Ubah Status')
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->label('Status Baru')
                                ->options([
                                    'draft' => 'Draft',
                                    'sent' => 'Terkirim',
                                    'paid' => 'Lunas',
                                    'overdue' => 'Jatuh Tempo',
                                    'cancelled' => 'Dibatalkan',
                                ])
                                ->required(),
                            Forms\Components\DatePicker::make('paid_at')
                                ->label('Tanggal Bayar')
                                ->visible(fn (Forms\Get $get) => $get('status') === 'paid'),
                        ])
                        ->action(function (array $data, $records) {
                            foreach ($records as $record) {
                                $updateData = ['status' => $data['status']];
                                if ($data['status'] === 'paid' && isset($data['paid_at'])) {
                                    $updateData['paid_at'] = $data['paid_at'];
                                } elseif ($data['status'] !== 'paid') {
                                    $updateData['paid_at'] = null;
                                }
                                $record->update($updateData);
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'view' => Pages\ViewInvoice::route('/{record}'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }

    public static function generateWhatsAppUrl(Invoice $record): string
    {
        $phone = $record->customer->phone ?? '';
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = "Halo {$record->customer->name},\n\n";
        $message .= "Berikut adalah tagihan invoice Anda:\n\n";
        $message .= "No. Invoice: {$record->invoice_number}\n";
        $message .= "Tanggal: {$record->invoice_date->format('d M Y')}\n";
        $message .= "Jatuh Tempo: {$record->due_date->format('d M Y')}\n";
        $message .= "Total: Rp " . number_format($record->total, 0, ',', '.') . "\n\n";
        $message .= "Silakan lakukan pembayaran sebelum tanggal jatuh tempo.\n\n";
        $message .= "Terima kasih.";

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}
