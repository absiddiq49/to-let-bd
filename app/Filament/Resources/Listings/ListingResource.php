<?php
namespace App\Filament\Resources\Listings;

use App\Models\Listing;
use Filament\Actions\{Action, DeleteAction};
use Filament\Resources\Resource;
use Filament\Tables\Columns\{ImageColumn, TextColumn};
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ListingResource extends Resource {
    protected static ?string $model = Listing::class;
    protected static ?string $navigationLabel = 'বিজ্ঞাপন';

    public static function table(Table $table): Table {
        return $table->defaultSort('created_at', 'desc')->columns([
            ImageColumn::make('photo')->disk('public')->label('ছবি'),
            TextColumn::make('district')->label('জেলা')->searchable(),
            TextColumn::make('area')->label('এলাকা')->searchable(),
            TextColumn::make('type')->label('ধরন'),
            TextColumn::make('rent')->label('ভাড়া')->sortable(),
            TextColumn::make('user.phone')->label('মোবাইল'),
            TextColumn::make('status')->label('অবস্থা')->badge(),
            TextColumn::make('reports_count')->counts('reports')->label('রিপোর্ট')->sortable(),
        ])->filters([
            SelectFilter::make('status')->options(['pending' => 'অপেক্ষমাণ', 'approved' => 'প্রকাশিত', 'rejected' => 'বাতিল']),
        ])->recordActions([
            Action::make('approve')->label('অনুমোদন')->color('success')
                ->visible(fn (Listing $record) => $record->status !== 'approved')
                ->action(fn (Listing $record) => $record->forceFill(['status' => 'approved', 'expires_at' => now()->addDays(30)])->save()),
            Action::make('reject')->label('বাতিল')->color('warning')->requiresConfirmation()
                ->action(fn (Listing $record) => $record->forceFill(['status' => 'rejected'])->save()),
            DeleteAction::make(),
        ]);
    }
    public static function getPages(): array { return ['index' => Pages\ListListings::route('/')]; }
}
