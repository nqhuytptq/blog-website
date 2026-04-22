<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostsResource\Pages;
use App\Filament\Resources\PostsResource\RelationManagers;
use App\Models\Posts;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PostsResource extends Resource
{
    protected static ?string $model = Posts::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $modelLabel = 'Bài viết';
    protected static ?string $pluralModelLabel = 'Danh sách Bài viết';
    protected static ?string $navigationGroup = 'Quản lý Bài viết';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Tiêu đề')
                        ->required(),
                    Forms\Components\TextInput::make('thumbnail')
                        ->label('Link ảnh đại diện (URL)')
                        ->helperText('Hãy dán link ảnh từ Unsplash hoặc Facebook vào đây'),
                    Forms\Components\Select::make('category_id')
                        ->relationship('categories', 'name')
                        ->label('Chuyên mục')
                        ->required(),
                    Forms\Components\Select::make('tag_id')
                        ->relationship('tags', 'name')
                        ->label('Thẻ (Tag)')
                        ->createOptionForm([
                            Forms\Components\TextInput::make('name')
                                ->label('Tên Hashtag (Không cần dấu #)')
                                ->unique('tags', 'name')
                                ->required(),
                            Forms\Components\Toggle::make('status')
                                ->label('Trạng thái kích hoạt')
                                ->default(true),
                        ])
                        ->required(),
                    Forms\Components\Hidden::make('created_by')
                        ->default(fn() => auth()->id()),
                    Forms\Components\Textarea::make('description')
                        ->label('Mô tả ngắn'),
                    Forms\Components\RichEditor::make('content')
                        ->label('Nội dung')
                        ->required(),
                    Forms\Components\Toggle::make('status')
                        ->label('Đã xuất bản (Public)')
                        ->default(true)
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Ảnh')
                    ->rounded(),
                Tables\Columns\TextColumn::make('title')->label('Tiêu đề')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('categories.name')->label('Chuyên mục')->sortable(),
                Tables\Columns\TextColumn::make('users.name')->label('Tác giả')->sortable(),
                Tables\Columns\BooleanColumn::make('status')->label('Public'),
                Tables\Columns\TextColumn::make('created_at')->label('Ngày tạo')->dateTime('d/m/Y'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePosts::route('/create'),
            'edit' => Pages\EditPosts::route('/{record}/edit'),
        ];
    }    
}
