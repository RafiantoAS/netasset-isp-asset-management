<?php

namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Seeder;

class ProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            [
                'provider_code' => 'PRV-0001',
                'name' => 'PT Nusantara Fiber Network',
                'provider_type' => 'ISP',
                'asn' => 'AS64512',
                'contact' => 'Network Operations',
                'email' => 'noc@nusantarafiber.test',
                'phone' => '+62 21 5550 1001',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0002',
                'name' => 'PT Digital Connect Indonesia',
                'provider_type' => 'ISP',
                'asn' => 'AS64513',
                'contact' => 'Network Operations',
                'email' => 'noc@digitalconnect.test',
                'phone' => '+62 21 5550 1002',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0003',
                'name' => 'PT Cakrawala Data Network',
                'provider_type' => 'ISP',
                'asn' => 'AS64514',
                'contact' => 'Network Operations',
                'email' => 'noc@cakrawaladata.test',
                'phone' => '+62 21 5550 1003',
                'address' => 'Bandung, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0004',
                'name' => 'PT Prima Network Exchange',
                'provider_type' => 'NAP',
                'asn' => 'AS64515',
                'contact' => 'Network Operations',
                'email' => 'noc@primanetwork.test',
                'phone' => '+62 21 5550 1004',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0005',
                'name' => 'PT Metro Digital Access',
                'provider_type' => 'ISP',
                'asn' => 'AS64516',
                'contact' => 'Network Operations',
                'email' => 'noc@metrodigital.test',
                'phone' => '+62 21 5550 1005',
                'address' => 'Surabaya, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0006',
                'name' => 'PT Arunika Broadband',
                'provider_type' => 'ISP',
                'asn' => 'AS64517',
                'contact' => 'Network Operations',
                'email' => 'noc@arunikabroadband.test',
                'phone' => '+62 21 5550 1006',
                'address' => 'Yogyakarta, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0007',
                'name' => 'PT Sentra Data Center',
                'provider_type' => 'Datacenter',
                'asn' => 'AS64518',
                'contact' => 'Data Center Operations',
                'email' => 'noc@sentradatacenter.test',
                'phone' => '+62 21 5550 1007',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0008',
                'name' => 'PT Awan Digital Nusantara',
                'provider_type' => 'Cloud',
                'asn' => 'AS64519',
                'contact' => 'Cloud Operations',
                'email' => 'support@awandigital.test',
                'phone' => '+62 21 5550 1008',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0009',
                'name' => 'PT Lintas Teknologi Mandiri',
                'provider_type' => 'Vendor',
                'asn' => 'AS64520',
                'contact' => 'Technical Support',
                'email' => 'support@lintasteknologi.test',
                'phone' => '+62 21 5550 1009',
                'address' => 'Semarang, Indonesia',
                'status' => 'inactive',
                'notes' => 'Simulated provider record for demonstration.',
            ],
            [
                'provider_code' => 'PRV-0010',
                'name' => 'PT Solusi Infrastruktur Digital',
                'provider_type' => 'Vendor',
                'asn' => 'AS64521',
                'contact' => 'Technical Support',
                'email' => 'support@solusiinfrastruktur.test',
                'phone' => '+62 21 5550 1010',
                'address' => 'Jakarta, Indonesia',
                'status' => 'active',
                'notes' => 'Simulated provider record for demonstration.',
            ],
        ];

        foreach ($providers as $provider) {
            Provider::updateOrCreate(
                ['provider_code' => $provider['provider_code']],
                $provider
            );
        }
    }
}
