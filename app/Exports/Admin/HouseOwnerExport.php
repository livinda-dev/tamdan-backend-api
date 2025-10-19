<?php

namespace App\Exports\Admin;

use App\Models\Owner;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class HouseOwnerExport implements FromQuery,WithHeadings,WithMapping
{

    public function query()
    {
        return Owner::query()
            ->select('name','owner_name','link','code','logo_path',
                'is_active','primary_phone','contact_phone1','address','status','telegram_chat','expired_date');
    }

    public function headings(): array
    {
        return [
            'name',
            'owner_name',
            'link',
            'code',
            'logo_path',
            'is_active',
            'primary_phone',
            'contact_phone1',
            'address',
            'status',
            'telegram_chat',
            'expired_date'
        ];
    }

    public function map($row): array
    {
        return [
            $row->name,
            $row->owner_name,
            $row->link,
            $row->code,
            $row->logo_path,
            $row->is_active,
            $row->primary_phone,
            $row->contact_phone1,
            $row->address,
            $row->status,
            $row->telegram_chat,
            $row->expired_date,
        ];
    }


}
