<?php

namespace App\Traits;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Relations\MorphOne;


trait HasContact {
    

    public function contact(): MorphOne
    {
        return $this->morphOne(Contact::class, 'contactable');
    }

    public function addContact($data)
    {
        $this->contact()->create([
            'first_name' => $data['first_name'] ?? '',
            'last_name' => $data['last_name'] ?? '',
            'email' => $data['email'] ?? '',
            'phone' => $data['phone'] ?? '',
            'mobile' => $data['mobile'] ?? '',
            'address_line_1' => $data['address_line_1'] ?? '',
            'address_line_2' => $data['address_line_2'] ?? '',
            'address_line_3' => $data['address_line_3'] ?? '',
            'address_line_4' => $data['address_line_4'] ?? '',
            'city' => $data['city'] ?? '',
            'region' => $data['region'] ?? '',
            'postcode' => $data['postcode'] ?? '',
            'country' => $data['country'] ?? '',
        ]);
    }

    public function updateContact($data)
    {
        $contact = $this->contact;
        
        $this->contact()->updateOrCreate(
            [
                'contactable_id' => $this->id,
                'contactable_type' => $this::class
            ],
            [
            'first_name' => $data['first_name'] ?? '',
            'last_name' => $data['last_name'] ?? '',
            'email' => $data['email'] ?? $contact?->email,
            'phone' => $data['phone'] ?? $contact?->phone,
            'mobile' => $data['mobile'] ?? $contact?->mobile,
            'address_line_1' => $data['address_line_1'] ?? $contact?->address_line_1,
            'address_line_2' => $data['address_line_2'] ?? $contact?->address_line_2,
            'address_line_3' => $data['address_line_3'] ?? $contact?->address_line_3,
            'address_line_4' => $data['address_line_4'] ?? $contact?->address_line_4,
            'city' => $data['city'] ?? $contact?->city,
            'region' => $data['region'] ?? $contact?->region,
            'postcode' => $data['postcode'] ?? $contact?->postcode,
            'country' => $data['country'] ?? $contact?->country,
        ]);
    }
}