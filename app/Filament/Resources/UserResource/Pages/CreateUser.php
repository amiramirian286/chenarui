<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Helpers\Helper;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // return static::getModel()::create($data);
        Helper::send_sms(3, $data['phone'], 651343, ['name', 'PHONE', 'shop'], [$data['fname'].' عزیز'?? 'کاربر عزیز '.config('app.shop_name'), $data['phone'], config('app.shop_name')]);
        $record = static::getModel()::create($data);
        return $record;
    }
}
