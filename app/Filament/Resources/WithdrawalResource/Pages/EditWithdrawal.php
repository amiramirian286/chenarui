<?php

namespace App\Filament\Resources\WithdrawalResource\Pages;

use App\Filament\Resources\WithdrawalResource;
use App\Helpers\Helper;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class EditWithdrawal extends EditRecord
{
    protected static string $resource = WithdrawalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if ($data){
                if (Str::contains($record->user->fname, 'کاربرعزیز')) {
                    $name = $record->user->fname;
                }else{
                    $name = $record->user->fname.' عزیز';
                }

              


            if ($data['status'] == 3) {
                $user = User::find($record->user_id);
                if ($user->wallet < $record->price) {
                    Notification::make()
                        ->title('خطا در برداشت وجه')
                        ->danger()
                        ->body('موجودی کیف پول کاربر کافی نیست!')
                        ->send();
                    throw ValidationException::withMessages([
                        'status' => 'موجودی کیف پول کافی نیست!',
                    ]);
                }
                $user->wallet -= $record->price;
                $user->update();

        

                Helper::insert_transaction($record->user_id, null, $record->price, 4, '100', rand(10000, 99999) . $record->user_id);
                Helper::send_sms(2, $record->user->phone, 656767, ['name', 'id'], [$name, $record->id]);
            }
            if ($data['status'] == 2) {
                // Helper::insert_transaction($record->user_id, null, $record->price, 4, '100', rand(10000, 99999) . $record->user_id);
                Helper::send_sms(3, $record->user->phone, 967599, ['name', 'price', 'id'], [$name, number_format($record->price), $record->id]);
            }
            if ($data['status'] == 1) {
                // Helper::insert_transaction($record->user_id, null, $record->price, 4, '100', rand(10000, 99999) . $record->user_id);
                Helper::send_sms(2, $record->user->phone, 536172, ['name', 'price'], [$name, number_format($record->price)]);
            }

        }

        $record->update($data);

        return $record;
    }
}
