<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Artikel SEO';
    protected static ?string $modelLabel = 'Artikel';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Konten Artikel')->columns(2)->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul Artikel')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Informasi' => 'Informasi',
                        'Tips & Trik' => 'Tips & Trik',
                        'Event' => 'Event',
                        'Promo' => 'Promo',
                    ])
                    ->default('Informasi'),
                Forms\Components\DateTimePicker::make('published_at')->label('Tanggal Terbit')->default(now()),
                Forms\Components\Textarea::make('excerpt')->label('Ringkasan Singkat')->rows(2)->columnSpanFull(),
                Forms\Components\RichEditor::make('content')->label('Isi Artikel')->required()->columnSpanFull(),
                Forms\Components\FileUpload::make('image')->label('Gambar Cover')->image()->directory('articles'),
                Forms\Components\Toggle::make('is_published')->label('Terbitkan')->default(true),
            ]),
            Forms\Components\Section::make('SEO Meta')->collapsed()->schema([
                Forms\Components\TextInput::make('meta_title')->label('Meta Title'),
                Forms\Components\Textarea::make('meta_description')->label('Meta Description')->rows(2),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->limit(55),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge(),
                Tables\Columns\IconColumn::make('is_published')->label('Terbit')->boolean(),
                Tables\Columns\TextColumn::make('published_at')->label('Tanggal')->date('d M Y')->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
