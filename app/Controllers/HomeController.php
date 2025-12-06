<?php

namespace App\Controllers;

use App\Models\Department;
use App\Models\Gallery;
use App\Models\ImageManagement;
use App\Models\Member;
use App\Models\Profile;
use App\Models\Recruitment;
use App\Models\Registration;

class HomeController extends BaseController
{
    public function index()
    {
        $department = new Department();
        $profile = new Profile();
        $galllery = new Gallery();
        $member = new Member();
        $imageManagement = new ImageManagement();

        return view('home/index', [
            'title' => 'Himpunan Mahasiswa Komputer dan Akuntansi',
            'departments' => $department->findAll(),
            'profile' => $profile->first(),
            'members' => $member->where('status', 'Aktif')->countAllResults(),
            'outgoing' => $member->where('status', 'Demisioner')->countAllResults(),
            'structurals' => $imageManagement->findAll(),
            'galleries' =>$galllery->getAll(),
        ]);
    }

    public function registration()
    {
        $data = $this->request->getPost();
        $recruitment = new Recruitment();
        $data['recruitment_id'] = $recruitment->getLastId();
        $status = $recruitment->getStatus($data['recruitment_id']);

        if ($status == 'Ditutup') {
            return response()->setJSON([
                'status' => 'fail',
                'message' => 'Pendaftaran ditutup',
                'errors' => [],
            ]);
        }

        $registration = new Registration();
        $files = $this->request->getFiles();

        foreach ($files as $key => $file) {
            $data[$key] = $file->getRandomName();
        }

        if (!$registration->save($data)) {
            return response()->setJSON([
                'status' => 'fail',
                'message' => 'Data tidak valid. Mohon periksa kembali',
                'errors' => $registration->errors(),
            ]);
        }

        foreach ($files as $key => $file) {
            $path = 'data/' . ($key == 'photo' ? 'photos' : 'certificates');
            $file->move($path, $data[$key]);
        }

        return response()->setJSON([
            'status' => 'OK',
            'message' => 'Pendaftaran berhasil. Terima kasih!',
        ]);
    }

    public function test()
    {
        // $user = $this->request->getVar('username') ?? '';
        // $user = 'maakmall';
        // $api = "https://i.instagram.com/api/v1/users/web_profile_info/?username=";
        // $header = "User-Agent':'Instagram 76.0.0.15.395 Android (24/7.0; 640dpi; 1440x2560; samsung; SM-G930F; herolte; samsungexynos8890; en_US; 138226743)";
        // $ch = curl_init($api . $user);
        // curl_setopt($ch, CURLOPT_USERAGENT, $header);
        // curl_setopt($ch, CURLOPT_REFERER, 'https://www.instagram.com/');
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, array("x-ig-app-id: 567067343352427"));
        // $result = curl_exec($ch);
        // curl_close($ch);
        // $result = json_decode($result);
        // $status = $result?->status;

        // if ($status == "ok") {
        //     $username = $result->data->user->username;
        //     $fullname = $result->data->user->full_name;
        //     $isprivate = $result->data->user->is_private;

        //     if ($isprivate == TRUE) {
        //         $isprivate = "True";
        //     } else {
        //         $isprivate = "No";
        //     }

        //     $isverified = $result->data->user->is_verified;

        //     if ($isverified == TRUE) {
        //         $isverified = "Yes";
        //     } else {
        //         $isverified = "No";
        //     }

        //     $url = $result->data->user->external_url;
        //     if ($url == "") {
        //         $url = "No URL";
        //     }

        //     $biography = $result->data->user->biography;
        //     if ($biography == "") {
        //         $biography = "No Biography";
        //     }
        //     $followercount = $result->data->user->edge_followed_by->count;
        //     $followingcount = $result->data->user->edge_follow->count;
        //     $totalpost = $result->data->user->edge_owner_to_timeline_media->count;

        //     $dp_hd = $result->data->user->profile_pic_url_hd;
        //     $dp = $result->data->user->profile_pic_url;
        //     echo "Name : <b>" . $fullname . "</b><br>";
        //     echo "Username :  <b>" . "<a href='https://instagram.com/$username'>$username</a>" . " </b><br>";
        //     echo "BioGraphy : <b>" . $biography . "</b><br>";
        //     echo "URL : <b>" . "<a href='$url'>$url</a>" . "</b><br>";
        //     echo "Is Verified Account : <b>" . $isverified . "</b><br>";
        //     echo "Is Private Account <b>: " . $isprivate . "</b><br>";
        //     echo "Total Posts : <b>" . $totalpost . "</b><br>";
        //     echo "Total Followers : <b>" . $followercount . "</b><br>";
        //     echo "Total Following : <b>" . $followingcount . "</b><br>";
        //     echo "DP : <b><a href='$dp_hd'>High Quality</a> | <a href='$dp'>Normal Quality</a></b><br>";
        // } else {
        //     echo "Error";
        // }

        // echo <<< PHP
        // <script>
        // const api = `https://i.instagram.com/api/v1/users/web_profile_info/?username=maakmall`;
        // const header = new Headers({
        //     "User-Agent": "Instagram 76.0.0.15.395 Android (24/7.0; 640dpi; 1440x2560; samsung; SM-G930F; herolte; samsungexynos8890; en_US; 138226743)",
        //     "x-ig-app-id": "567067343352427",
        //     "Referer": "https://www.instagram.com/"
        // });

        // fetch(api, {
        //     method: "GET",
        //     mode: "no-cors",
        //     headers: header,
        //     redirect: "follow",
        //     // referer: "https://www.instagram.com/"
        // })
        // .then(response => response.json())
        // .then(result => {
        //     const status = result.status;
        //     if (status === "ok") {
        //     const username = result.data.user.username;
        //     const fullname = result.data.user.full_name;
        //     const isprivate = result.data.user.is_private ? "True" : "No";
        //     const isverified = result.data.user.is_verified ? "Yes" : "No";
        //     const url = result.data.user.external_url || "No URL";
        //     const biography = result.data.user.biography || "No Biography";
        //     const followercount = result.data.user.edge_followed_by.count;
        //     const followingcount = result.data.user.edge_follow.count;
        //     const totalpost = result.data.user.edge_owner_to_timeline_media.count;
        //     const dp_hd = result.data.user.profile_pic_url_hd;
        //     const dp = result.data.user.profile_pic_url;

        //     console.log(`Name : `);
        //     console.log(`Username : `);
        //     console.log(`BioGraphy : `);
        //     console.log(`URL : `);
        //     console.log(`Is Verified Account : `);
        //     console.log(`Is Private Account : `);
        //     console.log(`Total Posts : `);
        //     console.log(`Total Followers : `);
        //     console.log(`Total Following : `);
        //     console.log(`DP : High Quality:  | Normal Quality: `);
        //     } else {
        //     console.log("Error");
        //     }
        // })
        // .catch(error => console.log(error));

        // </script>
        // PHP;

        // $member = new Member();
        //     $department = new Department();
        //     $registration = new Registration();
        //     $instagram = new Instagram('hamka_siu');
        //     $profile = new Profile();
        //     $recruitmentId = $registration->selectMax('recruitment_id', 'r')->first()['r'];
        //     dd($profile->first()['instagram']);
        //     return response()->setJSON([
        //         'member' => $member->where('status', 'Aktif')->countAllResults(),
        //         'department' => $department->countAllResults(),
        //         'registrar' => $registration->where('recruitment_id', $recruitmentId)->countAllResults(),
        //         'follower' => $instagram->getFollowersCount(),
        //         'instagram' => $profile->select('instagram')->first()['instagram'],
        //         'statistics' => $registration->statistics($recruitmentId)
        //     ]);

        $storage = disk_total_space('/');
        $free_storage = disk_free_space('/');
        $ram = round(memory_get_usage(true) / 1024 / 1024, 2);
        
        // Mengonversi ukuran storage menjadi megabyte (MB)
        $storage_mb = round($storage / 1024 / 1024, 2);
        $free_storage_mb = round($free_storage / 1024 / 1024, 2);
        
        // Menggunakan fungsi CodeIgniter untuk mendapatkan informasi bandwidth
        // $this->load->helper('file');
        // $bandwidth = get_file_info('http://example.com/file.zip', 'size');
        
        // Menampilkan informasi sistem
        echo "Total Storage: " . $storage_mb . " MB<br>";
        echo "Free Storage: " . $free_storage_mb . " MB<br>";
        echo "RAM Usage: " . $ram . " MB<br>";
        // echo "Bandwidth Usage: " . $bandwidth . " bytes<br>";
    }
}
