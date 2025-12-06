<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Profile extends Seeder
{
    public function run()
    {
        $data = [
            'description' => 'HAMKA merupakan suatu organisasi jurusan yang berada di jenjang perguruan tinggi yang di selenggarakan oleh dan untuk mahasiswa. Guna melaksanakan kegiatan di bidang pengembangan akademik dan non akademik.',
            'vision'      => 'Mewujudkan HAMKA yang mampu mengembangkan potensi keilmuan, berfikir inovatif, berintegritas serta partisipatif dalam berorganisasi dengan menjunjung tinggi nilai kekeluargaan.',
            'mission'     => '<ul><li>Menumbuhkan jiwa mahasiswa yang lebih unggul, serta berfikir dalam bidang akademik dan non akademik.</li><li>Mewadahi mahasiswa untuk mengembangkan potensi serta kepekaan terhadap perkembangan teknologi.</li><li>Mempererat hubungan sesama fungsionaris HAMKA serta memperluas relasi dengan lembaga lain baik di dalam maupun diluar kampus.</li></ul>',
            'phone'       => '6287742310674',
            'email'       => 'HamkaSiu.10@gmail.com',
            'instagram'   => 'hamka_siu',
            'hero'        => 'hero.jpg',
            'logo'        => 'logo.png',
        ];

        $this->db->table('profiles')->insert($data);
    }
}
