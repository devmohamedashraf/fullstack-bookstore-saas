<?php

declare(strict_types=1);

namespace App\Filament\Resources\Books\Schemas;

use App\Models\Book;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state ?? ''))),

                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(Book::class, 'slug', ignoreRecord: true)
                    ->alphaDash()
                    ->helperText('The URL-friendly slug generated from the title.'),

                TextInput::make('author')
                    ->required()
                    ->maxLength(255),

                TextInput::make('price_minor_units')
                    ->label('Price')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->dehydrateStateUsing(fn ($state) => $state !== null ? (int) (round((float) $state * 100)) : null)
                    ->formatStateUsing(fn ($state) => $state !== null ? number_format($state / 100, 2, '.', '') : null)
                    ->placeholder('9.99')
                    ->helperText('Input the price in dollars (e.g. 9.99). It will automatically store as cents in the database.'),

                Textarea::make('description')
                    ->columnSpanFull()
                    ->rows(4),

                FileUpload::make('cover_image_path')
                    ->label('Cover Image')
                    ->image()
                    ->disk('public')
                    ->directory('books/covers')
                    ->imageCropAspectRatio('3:4')
                    ->imageResizeMode('force')
                    ->imageResizeTargetWidth('600')
                    ->imageResizeTargetHeight('800')
                    ->helperText('Cropped automatically to classic 3:4 book cover aspect ratio (600x800).'),

                FileUpload::make('private_file_path')
                    ->label('Private Book File (PDF/EPUB)')
                    ->required()
                    ->disk('local') // Secured locally inside storage/app (non-public)
                    ->directory('books/private')
                    ->acceptedFileTypes(['application/pdf', 'application/epub+zip', 'application/x-mobipocket-ebook'])
                    ->maxSize(51200) // 50MB
                    ->helperText('Secure private file upload. Shielded from the public web server.'),
            ]);
    }
}
