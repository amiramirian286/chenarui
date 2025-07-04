<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Helpers\Helper;


class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
    
    
    protected function beforeSave()
    {
        $user = $this->record;
        $formData = $this->data;
        if($formData['wallet'] != $user->wallet){
            $diff = $formData['wallet'] - $user->wallet;
            if($diff > 0){$type = 5; }else{$type = 6; }
            Helper::insert_transaction($user->id, null, abs($diff), $type, '100', rand(10000, 99999) . $user->id);
        }
    }
    
    
}
