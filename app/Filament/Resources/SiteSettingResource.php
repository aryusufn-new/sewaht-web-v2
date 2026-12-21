<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Web';
    protected static ?string $modelLabel = 'Pengaturan Web';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identitas & Hero')->columns(2)->schema([
                Forms\Components\TextInput::make('site_name')->label('Nama Usaha')->required(),
                Forms\Components\TextInput::make('tagline')->label('Tagline'),
                Forms\Components\TextInput::make('hero_title')->label('Judul Hero')->columnSpanFull(),
                Forms\Components\Textarea::make('hero_subtitle')->label('Subjudul Hero')->rows(2)->columnSpanFull(),
            ]),
            Forms\Components\Section::make('Kontak & Link')->columns(2)->schema([
                Forms\Components\TextInput::make('booking_url')->label('Link Booking Online')->url(),
                Forms\Components\TextInput::make('whatsapp_number')->label('No. WhatsApp (628...)'),
                Forms\Components\TextInput::make('instagram_handle')->label('Username Instagram (tanpa @)'),
                Forms\Components\TextInput::make('opening_hours')->label('Jam Buka'),
                Forms\Components\Textarea::make('address')->label('Alamat Lengkap')->rows(2)->columnSpanFull(),
                Forms\Components\TextInput::make('gmaps_url')->label('Link Google Maps')->url(),
                Forms\Components\TextInput::make('gmaps_review_url')->label('Link Review Google Maps')->url(),
            ]),
            Forms\Components\Section::make('SEO & Tracking')->columns(2)->schema([
                Forms\Components\TextInput::make('meta_title')->label('Meta Title Default')->columnSpanFull(),
                Forms\Components\Textarea::make('meta_description')->label('Meta Description Default')->rows(2)->columnSpanFull(),
                Forms\Components\TextInput::make('histats_id')->label('Histats ID'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('site_name')->label('Nama Website'),
                Tables\Columns\TextColumn::make('whatsapp_number')->label('WhatsApp'),
                Tables\Columns\TextColumn::make('booking_url')->label('Booking URL')->limit(40),
            ])
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
