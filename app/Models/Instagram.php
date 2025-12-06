<?php

namespace App\Models;

class Instagram 
{
    private string $url      = "https://i.instagram.com/api/v1/users/web_profile_info/?username=";
    private string $header   = "User-Agent':'Instagram 76.0.0.15.395 Android (24/7.0; 640dpi; 1440x2560; samsung; SM-G930F; herolte; samsungexynos8890; en_US; 138226743)";

    private ?object $result;

    public function __construct(string $username = '')
    {
        $ch = curl_init($this->url . $username);

        curl_setopt($ch, CURLOPT_USERAGENT, $this->header);
        curl_setopt($ch, CURLOPT_REFERER, 'https://www.instagram.com/');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("x-ig-app-id: 567067343352427"));

        $result = curl_exec($ch);
        curl_close($ch);
        $this->result = json_decode($result);
    }

    public function getFollowersCount(): int
    {
        return $this->result->data->user->edge_followed_by->count ?? 0;
    }

    public function getUsername(): string
    {
        return $this->result->data->user->username ?? '';
    }
}
