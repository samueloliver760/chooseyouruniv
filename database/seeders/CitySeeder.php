<?php

namespace Database\Seeders;

use App\Models\City;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cityData = [
            [
                'city_id' => 'CT-001',
                'city_name' => 'Kabupaten Lebak',
                'province_id' => 'PV-001',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'city_id' => 'CT-002',
                'city_name' => 'Kabupaten Pandeglang',
                'province_id' => 'PV-001',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-003',
                'city_name' => 'Kabupaten Serang',
                'province_id' => 'PV-001',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-004',
                'city_name' => 'Kabupaten Tangerang',
                'province_id' => 'PV-001',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-005',
                'city_name' => 'Kota Cilegon',
                'province_id' => 'PV-001',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-006',
                'city_name' => 'Kota Serang',
                'province_id' => 'PV-001',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-007',
                'city_name' => 'Kota Tangerang',
                'province_id' => 'PV-001',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-008',
                'city_name' => 'Kota Tangerang Selatan',
                'province_id' => 'PV-001',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-009',
                'city_name' => 'Kota Tangerang Selatan',
                'province_id' => 'PV-001',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-010',
                'city_name' => 'Kabupaten Bandung',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-011',
                'city_name' => 'Kabupaten Bandung Barat',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-012',
                'city_name' => 'Kabupaten Bekasi',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-013',
                'city_name' => 'Kabupaten Bogor',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-014',
                'city_name' => 'Kabupaten Ciamis',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-015',
                'city_name' => 'Kabupaten Cianjur',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-016',
                'city_name' => 'Kabupaten Cirebon',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-017',
                'city_name' => 'Kabupaten Garut',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-018',
                'city_name' => 'Kabupaten Indramayu',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-019',
                'city_name' => 'Kabupaten Karawang',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-020',
                'city_name' => 'Kabupaten Kuningan',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-021',
                'city_name' => 'Kabupaten Majalengka',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-022',
                'city_name' => 'Kabupaten Pangadaran',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-023',
                'city_name' => 'Kabupaten Purwakarta',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-024',
                'city_name' => 'Kabupaten Subang',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-025',
                'city_name' => 'Kabupaten Sukabumi',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-026',
                'city_name' => 'Kabupaten Sumedang',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-027',
                'city_name' => 'Kabupaten Tasikmalaya',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-028',
                'city_name' => 'Kota Bandung',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-029',
                'city_name' => 'Kota Banjar',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-030',
                'city_name' => 'Kota Bekasi',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-031',
                'city_name' => 'Kota Bogor',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-032',
                'city_name' => 'Kota Cimahi',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-033',
                'city_name' => 'Kota Cirebon',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-034',
                'city_name' => 'Kota Depok',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-035',
                'city_name' => 'Kota Sukabumi',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-036',
                'city_name' => 'Kota Tasikmalaya',
                'province_id' => 'PV-002',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-037',
                'city_name' => 'Kepulauan Seribu',
                'province_id' => 'PV-003',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-038',
                'city_name' => 'Jakarta Barat',
                'province_id' => 'PV-003',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-039',
                'city_name' => 'Jakarta Pusat',
                'province_id' => 'PV-003',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-040',
                'city_name' => 'Jakarta Selatan',
                'province_id' => 'PV-003',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-041',
                'city_name' => 'Jakarta Timur',
                'province_id' => 'PV-003',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-042',
                'city_name' => 'Jakarta Utara',
                'province_id' => 'PV-003',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-043',
                'city_name' => 'Kabupaten Banjarnegara',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-044',
                'city_name' => 'Kabupaten Banyumas',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-045',
                'city_name' => 'Kabupaten Batang',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-046',
                'city_name' => 'Kabupaten Blora',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-047',
                'city_name' => 'Kabupaten Boyolali',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-048',
                'city_name' => 'Kabupaten Brebes',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-049',
                'city_name' => 'Kabupaten Cilacap',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-050',
                'city_name' => 'Kabupaten Demak',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-051',
                'city_name' => 'Kabupaten Grobongan',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-052',
                'city_name' => 'Kabupaten Jepara',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-053',
                'city_name' => 'Kabupaten Karanganyar',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-054',
                'city_name' => 'Kabupaten Kebumen',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-055',
                'city_name' => 'Kabupaten Kendal',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-056',
                'city_name' => 'Kabupaten Klaten',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-057',
                'city_name' => 'Kabupaten Kudus',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-058',
                'city_name' => 'Kabupaten Magelang',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-059',
                'city_name' => 'Kabupaten Pati',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-060',
                'city_name' => 'Kabupaten Pekalongan',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-061',
                'city_name' => 'Kabupaten Pemalang',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-062',
                'city_name' => 'Kabupaten Purbalingga',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-063',
                'city_name' => 'Kabupaten Purworejo',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-064',
                'city_name' => 'Kabupaten Rembang',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-065',
                'city_name' => 'Kabupaten Semarang',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-066',
                'city_name' => 'Kabupaten Sragen',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-067',
                'city_name' => 'Kabupaten Sukoharjo',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-068',
                'city_name' => 'Kabupaten Tegal',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-069',
                'city_name' => 'Kabupaten Temanggung',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-070',
                'city_name' => 'Kabupaten Wonogiri',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-071',
                'city_name' => 'Kabupaten Wonosobo',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-072',
                'city_name' => 'Kota Magelang',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-073',
                'city_name' => 'Kota Pekalongan',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-074',
                'city_name' => 'Kota Salatiga',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-075',
                'city_name' => 'Kota Semarang',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-076',
                'city_name' => 'Kota Surakarta',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-077',
                'city_name' => 'Kota Tegal',
                'province_id' => 'PV-004',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-078',
                'city_name' => 'Kabupaten Bangkalan',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-079',
                'city_name' => 'Kabupaten Banyuwangi',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-080',
                'city_name' => 'Kabupaten Blitar',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-081',
                'city_name' => 'Kabupaten Bojonegoro',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-082',
                'city_name' => 'Kabupaten Bondowoso',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-083',
                'city_name' => 'Kabupaten Gresik',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-084',
                'city_name' => 'Kabupaten Jember',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-085',
                'city_name' => 'Kabupaten Jombang',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-086',
                'city_name' => 'Kabupaten Kediri',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-087',
                'city_name' => 'Kabupaten Lamongan',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-088',
                'city_name' => 'Kabupaten Lumajang',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-089',
                'city_name' => 'Kabupaten Madiun',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-090',
                'city_name' => 'Kabupaten Magetan',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-091',
                'city_name' => 'Kabupaten Malang',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-092',
                'city_name' => 'Kabupaten Mojokerto',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-093',
                'city_name' => 'Kabupaten Nganjuk',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-094',
                'city_name' => 'Kabupaten Ngawi',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-095',
                'city_name' => 'Kabupaten Pacitan',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-096',
                'city_name' => 'Kabupaten Pamekasan',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-097',
                'city_name' => 'Kabupaten Pasuruan',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-098',
                'city_name' => 'Kabupaten Ponorogo',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-099',
                'city_name' => 'Kabupaten Probolinggo',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-100',
                'city_name' => 'Kabupaten Sampang',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-101',
                'city_name' => 'Kabupaten Sidoarjo',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-102',
                'city_name' => 'Kabupaten Situbondo',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-103',
                'city_name' => 'Kabupaten Sumenep',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-104',
                'city_name' => 'Kabupaten Trenggalek',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-105',
                'city_name' => 'Kabupaten Tuban',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-106',
                'city_name' => 'Kabupaten Tulungagung',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-107',
                'city_name' => 'Kota Batu',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-108',
                'city_name' => 'Kota Blitar',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-109',
                'city_name' => 'Kota Kediri',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-110',
                'city_name' => 'Kota Madium',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-111',
                'city_name' => 'Kota Malang',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-112',
                'city_name' => 'Kota Mojokerto',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-113',
                'city_name' => 'Kota Pasuruan',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-114',
                'city_name' => 'Kota Probolinggo',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-115',
                'city_name' => 'Kota Surabaya',
                'province_id' => 'PV-005',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-116',
                'city_name' => 'Kabupaten Bantul',
                'province_id' => 'PV-006',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-117',
                'city_name' => 'Kabupaten Bantul',
                'province_id' => 'PV-006',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-118',
                'city_name' => 'Kabupaten Gunungkidul',
                'province_id' => 'PV-006',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-119',
                'city_name' => 'Kabupaten Sleman',
                'province_id' => 'PV-006',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-120',
                'city_name' => 'Kota Yogyakarta',
                'province_id' => 'PV-006',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-121',
                'city_name' => 'Kabupaten Badung',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-122',
                'city_name' => 'Kabupaten Bangli',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-123',
                'city_name' => 'Kabupaten Buleleng',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-124',
                'city_name' => 'Kabupaten Gianyar',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-125',
                'city_name' => 'Kabupaten Jembrana',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-126',
                'city_name' => 'Kabupaten Karangasem',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-127',
                'city_name' => 'Kabupaten Klungkung',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-128',
                'city_name' => 'Kabupaten Tabanan',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
            [
                'city_id' => 'CT-129',
                'city_name' => 'Kota Denpasar',
                'province_id' => 'PV-007',

                'created_at' => Carbon::now(),
                'updated_at' => NULL,               
            ],
        ];

        foreach ($cityData as $key => $val) {
            City::create($val);
        }
    }
}
