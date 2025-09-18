<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Website Resmi SMKN 4 Tasikmalaya</title>
</head>
<body>
    <x-navbar />
    <div class="container">
        <!-- IDENTITAS SKLA -->
           <div class="row">
            <div class="col-12">
                <div class="card bg-danger-subtle text-center rounded-3 my-5">
                     <div class="card-body ">
                                <h3>IDENTITAS SEKOLAH</h3>
                        </div>
                </div>
            </div>
           </div>
          <table class="table">
                <tr>
                    <td>a.</td>
                    <td>Nama Sekolah</td>
                    <td>SMK Negeri 4 Tasikmalaya</td>
                </tr>
                <tr>
                    <td>b.</td>
                    <td>NPSN</td>
                    <td>20276063</td>
                </tr>
                <tr>
                    <td>c.</td>
                    <td>Nomor Statistik Sekolah</td>
                    <td>401327810004</td>
                </tr>
                <tr>
                    <td>d.</td>
                    <td>Alamat</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Jalan</td>
                    <td>Jl Depok RT 02 RW 05</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Kelurahan</td>
                    <td>Sukamenak</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Kecamatan</td>
                    <td>Purbaratu</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Kota</td>
                    <td>Tasikmalaya</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Provinsi</td>
                    <td>Jawa Barat</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Telp / Faks</td>
                    <td>(0265) 7528981</td>
                </tr>
                <tr>
                    <td>e.</td>
                    <td>Pendirian</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Tahun Berdiri/Beroperasi</td>
                    <td>2010</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Nomor SK Pendirian</td>
                    <td>420/9/SK-BPPT/2012</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Tanggal</td>
                    <td>06 Februari 2012</td>
                </tr>
                <tr>
                    <td>f.</td>
                    <td>Lahan/Bangunan</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Kepemilikan</td>
                    <td>Pemerintah Daerah</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Status Tanah</td>
                    <td>Sertifikat Hak Milik</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Luas Tanah</td>
                    <td>13.229 m2</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Status Bangunan</td>
                    <td>Milik Pemerintah</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Luas Bangunan</td>
                    <td>2400 m2</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Nomor Rekening</td>
                    <td>010001001048306</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Nama Bank</td>
                    <td>BRI Cabang Tasikmalaya</td>
                </tr>
                <tr>
                    <td>g.</td>
                    <td>Akreditasi</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>No Sertifikat</td>
                    <td>782/BAN-S/M/SK/2019</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Oleh</td>
                    <td>BAN-S/M</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Berlaku Sampai</td>
                    <td>17 September 2024</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Nilai</td>
                    <td>A (UNGGUL) dengan Nilai 92<br>
                        Nilai Satuan Pendidikan : 92<br>
                        Prog. Keahlian Teknik Otomotif : 91<br>
                        Prog. Keahlian Teknik Komputer dan Informatika : 92</td>
                </tr>
                <tr>
                    <td>h.</td>
                    <td>Kepala Sekolah</td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Nama</td>
                    <td>Kurniawan, S.Pd, M.Pd.</td>
                </tr>
                <tr>
                    <td></td>
                    <td>NIP</td>
                    <td>19720809 199702 1 002</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Pangkat/Golongan</td>
                    <td>Pembina IV/b</td>
                </tr>
                <tr>
                    <td></td>
                    <td>No SK Pengangkatan</td>
                    <td>821.2/Kep.373-BKD/202</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Tanggal</td>
                    <td>10 Juli 2020</td>
                </tr>
        </table>
           <!-- TUTUP IDENTITAS SKLA -->

        <!-- SECTION SEJARAH -->
        <div class="row my-3" >
            @foreach ($data as $profil )
            <div class="col-12">
                <div class="card">
                            <div class="card-body bg-success-subtle text-center">
                                <h3>Sejarah SMK Negeri 4 Tasikmalaya</h3>
                            </div>
                </div>
                {{ $profil->sejarah}}
                <div class="card my-5">
                    <div class="card-body bg-secondary text-white text-center">
                        <h3>Visi</h3>
                    </div>
                    {{ $profil->visi}}
                </div>
                <div class="card my-5">
                    <div class="card-body bg-secondary text-white text-center">
                        <h3>Misi</h3>
                    </div>
                    {{ $profil->misi}}
                </div>
                @endforeach
            </div>
        </div>
        <!-- TUTUP SECTION SEJARAH -->
         <!-- KOMPETENSI KEAHLIAN -->
          <div class="row my-5" >
            <div class="col-12">
                <div class="card">
                    <div class="card-body bg-success-subtle text-center">
                        <h3>Kompetensi Keahlian</h3>
                    </div>
                </div>
                            <div class="row my-3" >
                                <div class="col-4">
                                    <div class="card shadow">
                                        <div class="card-body bg-success-subtle text-center">
                                            <img src="https://smkn4tsm-frida.vercel.app/_nuxt/pplg.DhbRSnK2.png" alt="" width="70px">
                                            <h3>PPLG</h3>
                                            <P>Pengembangan Perangkat Lunak dan Gim</P>
                                        </div>
                                    </div>
                               </div>
                               <div class="col-4">
                                    <div class="card shadow">
                                        <div class="card-body bg-warning-subtle text-center">
                                            <img src="https://smkn4tsm-frida.vercel.app/_nuxt/dkv.Btdc-HP2.png" alt="" width="85">
                                            <h3>DKV</h3>
                                            <p>Desain Komunikasi Visual</p>
                                        </div>
                                    </div>
                               </div>
                               <div class="col-4">
                                    <div class="card shadow">
                                        <div class="card-body bg-danger-subtle text-center">
                                            <img src="https://smkn4tsm-frida.vercel.app/_nuxt/tbsm.5YZNeyvV.png" alt="" width="65">
                                            <h3>TBSM</h3>
                                            <p>Teknik dan Bisnis Sepeda Motor</p>
                                        </div>
                                    </div>
                               </div>
                           </div>
                           <div class="row my-3">
                            <div class="col-6">
                                <div class="card shadow">
                                    <div class="card-body bg-primary-subtle text-center">
                                        <img src="https://smkn4tsm-frida.vercel.app/_nuxt/tjkt.XeO8V4_I.png" alt="" width="70">
                                            <h3>TJKT</h3>
                                            <p>Teknik Jaringan Komputer dan Telekomunikasi</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card shadow">
                                    <div class="card-body bg-secondary-subtle text-center">
                                        <img src="https://smkn4tsm-frida.vercel.app/_nuxt/toi.BFD6ZBmB.png" alt="" width="80">
                                            <h3>TOI</h3>
                                            <p>Teknik Otomasi Industri</p>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
        </div>
        <!-- TUTUP KK -->
        <div class="card my-5">
                    <div class="card-body bg-success-subtle text-center">
                        <h3>Struktur Organisasi</h3>
                    </div>
                    <img width="100%" src="https://www.smkn4-tsm.sch.id/images/organisasi2025.jpg" alt="">
        </div>

    </div>
    <x-footer />
    
    <script src="vendor/js/bootstrap.bundle.min.js"></script>
</body>
</html>
