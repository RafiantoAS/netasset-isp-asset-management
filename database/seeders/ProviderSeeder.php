<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provider;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            [
                'provider_code' => 'PRV-0001',
                'name' => 'PT Telkom Indonesia',
                'provider_type' => 'ISP',
                'asn' => 'AS7713',
                'contact' => 'Network Operations',
                'email' => 'noc@telkom.co.id',
                'phone' => '+62 21 5215109',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0002',
                'name' => 'PT Indosat Tbk',
                'provider_type' => 'ISP',
                'asn' => 'AS4761',
                'contact' => 'Network Operations',
                'email' => 'noc@indosat.com',
                'phone' => '+62 21 30003001',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0003',
                'name' => 'PT XL Axiata Tbk',
                'provider_type' => 'ISP',
                'asn' => 'AS24203',
                'contact' => 'Network Operations',
                'email' => 'noc@xl.co.id',
                'phone' => '+62 21 5761881',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0004',
                'name' => 'PT Lintasarta',
                'provider_type' => 'NAP',
                'asn' => 'AS4800',
                'contact' => 'Network Operations',
                'email' => 'noc@lintasarta.co.id',
                'phone' => '+62 21 2302345',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0005',
                'name' => 'PT Biznet Networks',
                'provider_type' => 'ISP',
                'asn' => 'AS17451',
                'contact' => 'Network Operations',
                'email' => 'noc@biznetnetworks.com',
                'phone' => '+62 21 57998888',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0006',
                'name' => 'PT Cyberindo Aditama',
                'provider_type' => 'ISP',
                'asn' => 'AS7597',
                'contact' => 'Network Operations',
                'email' => 'noc@cbn.net.id',
                'phone' => '+62 21 29999999',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0007',
                'name' => 'PT Data Center Indonesia',
                'provider_type' => 'Datacenter',
                'asn' => 'AS136052',
                'contact' => 'Data Center Operations',
                'email' => 'noc@datacenterindonesia.com',
                'phone' => '+62 21 55555555',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0008',
                'name' => 'PT Example Cloud Indonesia',
                'provider_type' => 'Cloud',
                'asn' => 'AS139999',
                'contact' => 'Cloud Operations',
                'email' => 'support@examplecloud.id',
                'phone' => '+62 21 66666666',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0009',
                'name' => 'PT Legacy Network',
                'provider_type' => 'Vendor',
                'asn' => 'AS65001',
                'contact' => 'Network Support',
                'email' => 'support@legacynetwork.id',
                'phone' => '+62 21 77777777',
                'address' => 'Jakarta, Indonesia',
                'status' => 'inactive',
                'notes' => null,
            ],

            [
                'provider_code' => 'PRV-0010',
                'name' => 'PT Network Equipment Indonesia',
                'provider_type' => 'Vendor',
                'asn' => 'AS65002',
                'contact' => 'Technical Support',
                'email' => 'support@networkequipment.id',
                'phone' => '+62 21 88888888',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => null,
            ],
        ];

        foreach ($providers as $provider) {
            Provider::create($provider);
        }
    }
}
