<?php

namespace App\Services;

use App\Models\User;

class DprdHierarchyService
{
    /**
     * Daftar Divisi Resmi di Lingkungan Sekretariat DPRD Kota Yogyakarta
     */
    public static function getDivisions(): array
    {
        return [
            'Sub Bagian Umum dan Kepegawaian',
            'Sub Bagian Keuangan',
            'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
            'Administrasi Umum',
            'Pimpinan DPRD / Sekretariat Dewan'
        ];
    }

    /**
     * Informasi Profil, Alamat & Kontak Resmi Sekretariat DPRD Kota Yogyakarta
     */
    public static function getDprdProfile(): array
    {
        return [
            'institution' => 'PEMERINTAH KOTA YOGYAKARTA',
            'legislature_title' => 'DEWAN PERWAKILAN RAKYAT DAERAH',
            'secretariat_title' => 'SEKRETARIAT DEWAN PERWAKILAN RAKYAT DAERAH',
            'javanese_script' => 'ꦱꦼꦏꦿꦺꦠꦫꦶꦪꦠ꧀ ꦢꦥꦫꦢ',
            'address' => 'Jl. IPDA Tut Harsono No.43, Muja Muju, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55165',
            'phone' => '(0274) 540650',
            'fax' => '(0274) 540651',
            'email' => 'dprd@jogjakota.go.id',
            'hotline_sms' => '08122780001',
            'hotline_email' => 'upik@jogjakota.go.id',
            'website' => 'www.setwan.jogjakota.go.id',
            'postal_code' => '55165'
        ];
    }

    /**
     * Dapatkan Pejabat Resmi Sekretariat DPRD Kota Yogyakarta
     */
    public static function getOfficialPejabat(): array
    {
        return [
            'sekwan' => [
                'name' => 'Antonius Bambang Agung Adrijanto, S.I.',
                'title' => 'Sekretaris DPRD Kota Yogyakarta',
                'nip' => '19700815 199603 1 004',
                'email' => 'sekwan@narasi.com'
            ],
            'kabag_umum' => [
                'name' => 'Tutiek Susiatun, S.I.P',
                'title' => 'Kepala Bagian Administrasi Umum',
                'nip' => '19740510 199803 2 005',
                'email' => 'kabag.umum@narasi.com'
            ],
            'kasubag_umum' => [
                'name' => 'Agus Hariyadi, S.E., M.M',
                'title' => 'Kepala Sub Bagian Umum dan Kepegawaian',
                'nip' => '19760312 200501 1 008',
                'email' => 'kasubag.umum@narasi.com'
            ],
            'kasubag_keuangan' => [
                'name' => 'Siti Maryam, S.I.P',
                'title' => 'Kepala Sub Bagian Keuangan',
                'nip' => '19781120 200604 2 012',
                'email' => 'kasubag.keuangan@narasi.com'
            ],
            'perencanaan' => [
                'name' => 'Juwita Rossaly Mokalu, S.E.',
                'title' => 'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
                'nip' => '19830704 200902 2 007',
                'email' => 'perencanaan@narasi.com'
            ]
        ];
    }

    /**
     * Dapatkan ID Pengguna Pejabat berdasarkan email
     */
    private static function getUserIdByEmail(string $email): ?int
    {
        $user = User::where('email', $email)->first();
        return $user ? $user->id : null;
    }

    /**
     * Dapatkan Alur Peng-ACC-an (Paraf Hierarki Berjenjang) Otomatis Berdasarkan Divisi
     * Sesuai Pejabat Resmi Sekretariat DPRD Kota Yogyakarta
     */
    public static function getApprovalHierarchy(string $division): array
    {
        $pejabat = self::getOfficialPejabat();

        switch ($division) {
            case 'Sub Bagian Umum dan Kepegawaian':
                return [
                    [
                        'step_order' => 1,
                        'role_type' => 'konseptor',
                        'approver_title' => 'Konseptor (Staff Bagian Umum)',
                        'approver_name' => 'Staff Sub Bagian Umum & Kepegawaian',
                        'approver_nip' => '-',
                        'user_id' => null,
                        'status' => 'approved',
                        'is_creator' => true
                    ],
                    [
                        'step_order' => 2,
                        'role_type' => 'verifikator_1',
                        'approver_title' => $pejabat['kasubag_umum']['title'],
                        'approver_name' => $pejabat['kasubag_umum']['name'],
                        'approver_nip' => $pejabat['kasubag_umum']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kasubag_umum']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 3,
                        'role_type' => 'verifikator_2',
                        'approver_title' => $pejabat['kabag_umum']['title'],
                        'approver_name' => $pejabat['kabag_umum']['name'],
                        'approver_nip' => $pejabat['kabag_umum']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kabag_umum']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 4,
                        'role_type' => 'penandatangan',
                        'approver_title' => $pejabat['sekwan']['title'],
                        'approver_name' => $pejabat['sekwan']['name'],
                        'approver_nip' => $pejabat['sekwan']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['sekwan']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ]
                ];

            case 'Sub Bagian Keuangan':
                return [
                    [
                        'step_order' => 1,
                        'role_type' => 'konseptor',
                        'approver_title' => 'Konseptor (Staff Keuangan)',
                        'approver_name' => 'Staff Sub Bagian Keuangan',
                        'approver_nip' => '-',
                        'user_id' => null,
                        'status' => 'approved',
                        'is_creator' => true
                    ],
                    [
                        'step_order' => 2,
                        'role_type' => 'verifikator_1',
                        'approver_title' => $pejabat['kasubag_keuangan']['title'],
                        'approver_name' => $pejabat['kasubag_keuangan']['name'],
                        'approver_nip' => $pejabat['kasubag_keuangan']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kasubag_keuangan']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 3,
                        'role_type' => 'verifikator_2',
                        'approver_title' => $pejabat['kabag_umum']['title'],
                        'approver_name' => $pejabat['kabag_umum']['name'],
                        'approver_nip' => $pejabat['kabag_umum']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kabag_umum']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 4,
                        'role_type' => 'penandatangan',
                        'approver_title' => $pejabat['sekwan']['title'],
                        'approver_name' => $pejabat['sekwan']['name'],
                        'approver_nip' => $pejabat['sekwan']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['sekwan']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ]
                ];

            case 'Tim Kerja Perencanaan Evaluasi dan Pelaporan':
                return [
                    [
                        'step_order' => 1,
                        'role_type' => 'konseptor',
                        'approver_title' => 'Konseptor (Staff Perencanaan)',
                        'approver_name' => 'Staff Tim Kerja Perencanaan',
                        'approver_nip' => '-',
                        'user_id' => null,
                        'status' => 'approved',
                        'is_creator' => true
                    ],
                    [
                        'step_order' => 2,
                        'role_type' => 'verifikator_1',
                        'approver_title' => 'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
                        'approver_name' => $pejabat['perencanaan']['name'],
                        'approver_nip' => $pejabat['perencanaan']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['perencanaan']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 3,
                        'role_type' => 'verifikator_2',
                        'approver_title' => $pejabat['kabag_umum']['title'],
                        'approver_name' => $pejabat['kabag_umum']['name'],
                        'approver_nip' => $pejabat['kabag_umum']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kabag_umum']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 4,
                        'role_type' => 'penandatangan',
                        'approver_title' => $pejabat['sekwan']['title'],
                        'approver_name' => $pejabat['sekwan']['name'],
                        'approver_nip' => $pejabat['sekwan']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['sekwan']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ]
                ];

            case 'Pimpinan DPRD / Sekretariat Dewan':
                return [
                    [
                        'step_order' => 1,
                        'role_type' => 'konseptor',
                        'approver_title' => 'Konseptor (Sekretariat Pimpinan)',
                        'approver_name' => 'Notulis / Sekretariat Pimpinan Dewan',
                        'approver_nip' => '-',
                        'user_id' => null,
                        'status' => 'approved',
                        'is_creator' => true
                    ],
                    [
                        'step_order' => 2,
                        'role_type' => 'verifikator_1',
                        'approver_title' => $pejabat['kabag_umum']['title'],
                        'approver_name' => $pejabat['kabag_umum']['name'],
                        'approver_nip' => $pejabat['kabag_umum']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kabag_umum']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 3,
                        'role_type' => 'verifikator_2',
                        'approver_title' => $pejabat['sekwan']['title'],
                        'approver_name' => $pejabat['sekwan']['name'],
                        'approver_nip' => $pejabat['sekwan']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['sekwan']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 4,
                        'role_type' => 'penandatangan',
                        'approver_title' => 'Ketua DPRD Kota Yogyakarta',
                        'approver_name' => 'F.X. Wisnu Sabdono Putro, S.H.',
                        'approver_nip' => '-',
                        'user_id' => null,
                        'status' => 'pending',
                        'is_creator' => false
                    ]
                ];

            case 'Administrasi Umum':
            default:
                return [
                    [
                        'step_order' => 1,
                        'role_type' => 'konseptor',
                        'approver_title' => 'Konseptor (Staff Administrasi)',
                        'approver_name' => 'Staff Administrasi Umum',
                        'approver_nip' => '-',
                        'user_id' => null,
                        'status' => 'approved',
                        'is_creator' => true
                    ],
                    [
                        'step_order' => 2,
                        'role_type' => 'verifikator_1',
                        'approver_title' => $pejabat['kasubag_umum']['title'],
                        'approver_name' => $pejabat['kasubag_umum']['name'],
                        'approver_nip' => $pejabat['kasubag_umum']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kasubag_umum']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 3,
                        'role_type' => 'verifikator_2',
                        'approver_title' => $pejabat['kabag_umum']['title'],
                        'approver_name' => $pejabat['kabag_umum']['name'],
                        'approver_nip' => $pejabat['kabag_umum']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['kabag_umum']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ],
                    [
                        'step_order' => 4,
                        'role_type' => 'penandatangan',
                        'approver_title' => $pejabat['sekwan']['title'],
                        'approver_name' => $pejabat['sekwan']['name'],
                        'approver_nip' => $pejabat['sekwan']['nip'],
                        'user_id' => self::getUserIdByEmail($pejabat['sekwan']['email']),
                        'status' => 'pending',
                        'is_creator' => false
                    ]
                ];
        }
    }

    /**
     * Dapatkan Template Naskah Dinas Populer Sekretariat DPRD Kota Yogyakarta
     */
    public static function getTemplates(): array
    {
        return [
            'undangan_rapat' => [
                'type' => 'undangan',
                'title' => 'Undangan Rapat Koordinasi Sekretariat DPRD',
                'classification_code' => '005',
                'urgency' => 'Penting',
                'attachment' => '1 (satu) Berkas',
                'recipient' => "Yth. Kepala Organisasi Perangkat Daerah (OPD)\nDi Lingkungan Pemerintah Kota Yogyakarta",
                'recipient_address' => 'di Tempat',
                'opening' => 'Mengharap dengan hormat kehadiran Bapak/Ibu/Saudara pada rapat yang akan diselenggarakan pada:',
                'content' => "Hari / Tanggal : Kamis, 26 November 2026\nWaktu : 09.00 WIB s.d. Selesai\nTempat : Ruang Rapat Sekretariat DPRD Kota Yogyakarta, Jl. IPDA Tut Harsono No.43, Muja Muju, Umbulharjo, Yogyakarta\nAcara : Rapat Koordinasi Evaluasi Pelaksanaan Program Kerja dan Pelayanan Administrasi Sekretariat DPRD Kota Yogyakarta.",
                'closing' => 'Mengingat pentingnya acara tersebut, kami mohon kehadiran tepat pada waktunya. Atas perhatian dan kerjasamanya diucapkan terima kasih.',
                'tembusan' => "1. Ketua DPRD Kota Yogyakarta\n2. Walikota Yogyakarta\n3. Pertinggal"
            ],
            'surat_tugas' => [
                'type' => 'tugas',
                'title' => 'Surat Perintah Tugas Koordinasi dan Konsultasi Dinas',
                'classification_code' => '090',
                'urgency' => 'Biasa',
                'attachment' => '-',
                'recipient' => "Pegawai yang Ditugaskan\nSekretariat DPRD Kota Yogyakarta",
                'recipient_address' => 'di Yogyakarta',
                'opening' => 'Sekretaris Dewan Perwakilan Rakyat Daerah Kota Yogyakarta dengan ini memberikan tugas kepada:',
                'content' => "Untuk melaksanakan Perjalanan Dinas Dalam Daerah / Koordinasi Teknis Kearsipan dan Tata Usaha Pemerintahan di Lingkungan Pemerintah Kota Yogyakarta.\n\nDemikian Surat Tugas ini dibuat untuk dapat dilaksanakan dengan penuh tanggung jawab dan setelah selesai melaksanakan tugas segera menyampaikan laporan tertulis.",
                'closing' => 'Surat tugas ini berlaku sejak tanggal ditetapkan sampai dengan selesainya pelaksanaan tugas.',
                'tembusan' => "1. Kepala Bagian Administrasi Umum\n2. Pertinggal"
            ],
            'nota_dinas' => [
                'type' => 'nota_dinas',
                'title' => 'Nota Dinas Koordinasi Dukungan Fasilitas Perkantoran',
                'classification_code' => '170',
                'urgency' => 'Segera',
                'attachment' => '2 Lembar',
                'recipient' => 'Yth. Kepala Bagian Administrasi Umum Sekretariat DPRD Kota Yogyakarta',
                'recipient_address' => 'di Tempat',
                'opening' => 'Bersama ini disampaikan dengan hormat hal-hal sebagai berikut:',
                'content' => 'Sehubungan dengan kelancaran kegiatan administrasi dan operasional perkantoran Sekretariat DPRD Kota Yogyakarta, mohon dukungan fasilitas sarana dan prasarana penataan naskah dinas serta kearsipan demi kelancaran kegiatan dimaksud.',
                'closing' => 'Demikian atas bantuan dan kerja sama yang baik disampaikan terima kasih.',
                'tembusan' => '1. Sekretaris DPRD Kota Yogyakarta'
            ],
            'surat_biasa' => [
                'type' => 'biasa',
                'title' => 'Penyampaian Bahan / Data Informasi Pelayanan Publik',
                'classification_code' => '045',
                'urgency' => 'Biasa',
                'attachment' => '1 Berkas',
                'recipient' => "Yth. Kepala Dinas Komunikasi, Informatika dan Persandian Kota Yogyakarta\nKompleks Balaikota Timoho",
                'recipient_address' => 'di Tempat',
                'opening' => 'Dengan hormat,',
                'content' => 'Menindaklanjuti permohonan keterbukaan informasi dan sinkronisasi data arsip, dengan ini kami sampaikan berkas materi naskah dinas dan arsip kegiatan Sekretariat DPRD Kota Yogyakarta.',
                'closing' => 'Demikian untuk menjadikan periksa dan dapat dipergunakan sebagaimana mestinya.',
                'tembusan' => '1. Pertinggal'
            ]
        ];
    }

    /**
     * Generate Nomor Surat Resmi Sesuai Tata Naskah Dinas Sekretariat DPRD Kota Yogyakarta
     */
    public static function generateLetterNumber(string $classificationCode, string $division, ?string $signatoryTitle = null): string
    {
        $year = date('Y');
        $monthRoman = self::getRomanMonth((int) date('n'));
        $seq = rand(100, 999);

        $isDewan = str_contains(strtolower($division), 'pimpinan') || str_contains(strtolower($signatoryTitle ?? ''), 'ketua');
        $codePrefix = !empty($classificationCode) ? $classificationCode : '005';
        $agency = $isDewan ? 'DPRD' : 'Setwan';

        return "{$codePrefix}/{$seq}/{$agency}/{$monthRoman}/{$year}";
    }

    private static function getRomanMonth(int $month): string
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $map[$month] ?? 'I';
    }
}
