<?php

namespace Database\Seeders;

use App\Configuration;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $date=Carbon::now();
        //
        $ven_configurations = array(
            array('id' => '1', 'key' => 'two_factor_authentication', 'value' => '0', 'updated_at' => $date, "created_at" => $date),
            array('id' => '3', 'key' => 'site_logo_desktop', 'value' => 'YihOaCUsNWJj248XmkfH.png', 'updated_at' => $date, "created_at" => $date),
            array('id' => '6', 'key' => 'site_name', 'value' => 'CMS', 'updated_at' => $date, "created_at" => $date),
            array('id' => '7', 'key' => 'mail_host', 'value' => 'hos.hostht.pk', 'updated_at' => $date, "created_at" => $date),
            array('id' => '8', 'key' => 'mail_port', 'value' => '465', 'updated_at' => $date, "created_at" => $date),
            array('id' => '9', 'key' => 'mail_username', 'value' => 'announcements@clientdemo.codusk.net', 'updated_at' => $date, "created_at" => $date),
            array('id' => '10', 'key' => 'mail_password', 'value' => 'pk321#', 'updated_at' => $date, "created_at" => $date),
            array('id' => '11', 'key' => 'from_address', 'value' => 'no-reply@codusk.net', 'updated_at' => $date, "created_at" => $date),
            array('id' => '12', 'key' => 'from_name', 'value' => 'CMS', 'updated_at' => $date, "created_at" => $date),
            array('id' => '13', 'key' => 'mail_encryption', 'value' => 'ssl', 'updated_at' => $date, "created_at" => $date),
            array('id' => '14', 'key' => 'mail_driver', 'value' => 'smtp', 'updated_at' => $date, "created_at" => $date),
            array('id' => '15', 'key' => 'single_user_session', 'value' => '0', 'updated_at' => $date, "created_at" => $date),
            array('id' => '16', 'key' => 'site_logo_smartphone', 'value' => 'nwDkGsPSwwRzqUJ6zo4jeh9VInvcAmDgEdsmZped.png', 'updated_at' => $date, "created_at" => $date),
            array('id' => '17', 'key' => 'text_graphic_logo', 'value' => '1', 'updated_at' => $date, "created_at" => $date),
            array('id' => '18', 'key' => 'files_link', 'value' => 'http://localhost/wap/WAP-v4-S/public/uploads/images/', 'updated_at' => $date, "created_at" => $date)
        );

        Configuration::insert($ven_configurations);
    }
}
