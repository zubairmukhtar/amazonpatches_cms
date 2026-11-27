<?php

namespace Database\Seeders;

use App\Menu;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $date=Carbon::now();
        $um_menus = array(
            array('id' => '1', 'parent_id' => '0', 'icon' => 'ti-user', 'name' => 'User Management', 'route' => NULL, 'sort' => '2', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '2', 'parent_id' => '1', 'icon' => NULL, 'name' => 'Users', 'route' => 'users', 'sort' => '1', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '3', 'parent_id' => '1', 'icon' => NULL, 'name' => 'Roles', 'route' => 'roles', 'sort' => '2', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '4', 'parent_id' => '0', 'icon' => 'ti-files', 'name' => 'Master Files', 'route' => NULL, 'sort' => '3', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '5', 'parent_id' => '4', 'icon' => NULL, 'name' => 'Networks', 'route' => 'network', 'sort' => '1', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '9', 'parent_id' => '0', 'icon' => 'ti-bar-chart', 'name' => 'Reports', 'route' => NULL, 'sort' => '7', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '10', 'parent_id' => '9', 'icon' => NULL, 'name' => 'Report', 'route' => 'reports', 'sort' => '1', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '11', 'parent_id' => '0', 'icon' => 'ti-pencil-alt', 'name' => 'Content Pages', 'route' => 'content', 'sort' => '6', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '13', 'parent_id' => '0', 'icon' => 'ti-home', 'name' => 'Dashboard', 'route' => 'dashboard', 'sort' => '1', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '14', 'parent_id' => '0', 'icon' => 'ion-android-note', 'name' => 'Logs', 'route' => NULL, 'sort' => '6', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '15', 'parent_id' => '14', 'icon' => NULL, 'name' => 'Users Logins', 'route' => 'log.user', 'sort' => '1', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '16', 'parent_id' => '14', 'icon' => NULL, 'name' => 'User Actions', 'route' => 'log.action', 'sort' => '2', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '21', 'parent_id' => '0', 'icon' => 'ti-settings', 'name' => 'Settings', 'route' => 'settings', 'sort' => '7', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '22', 'parent_id' => '0', 'icon' => 'fab fa-google', 'name' => 'SEO', 'route' => 'seo', 'sort' => '8', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '23', 'parent_id' => '0', 'icon' => 'fa fa-id-card', 'name' => 'Clients', 'route' => 'clients', 'sort' => '5', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '25', 'parent_id' => '0', 'icon' => 'ti-layout', 'name' => 'Site Management', 'route' => NULL, 'sort' => '5', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '26', 'parent_id' => '25', 'icon' => NULL, 'name' => 'FAQ Category', 'route' => 'faq.category', 'sort' => '1', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '27', 'parent_id' => '0', 'icon' => 'fa fa-comment', 'name' => 'Blogs', 'route' => NULL, 'sort' => '5', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '28', 'parent_id' => '27', 'icon' => NULL, 'name' => 'Category', 'route' => 'blog.category', 'sort' => '1', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '29', 'parent_id' => '25', 'icon' => NULL, 'name' => 'FAQ', 'route' => 'faq', 'sort' => '2', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '30', 'parent_id' => '27', 'icon' => NULL, 'name' => 'Post', 'route' => 'blog.post', 'sort' => '2', 'status' => '1', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '31', 'parent_id' => '0', 'icon' => 'fas fa-photo-video', 'name' => 'Media Gallery', 'route' => 'media', 'sort' => '4', 'status' => '1', 'created_at' => $date, 'updated_at' => $date)
        );

        Menu::insert($um_menus);
        //
    }
}
