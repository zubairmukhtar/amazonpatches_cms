<?php

namespace Database\Seeders;

use App\Permission;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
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
        $um_permissions = array(
            array('id' => '1', 'menu_id' => '2', 'name' => 'add', 'route' => 'users.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '2', 'menu_id' => '2', 'name' => 'edit', 'route' => 'users.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '3', 'menu_id' => '2', 'name' => 'status', 'route' => 'users.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '4', 'menu_id' => '2', 'name' => 'delete', 'route' => 'users.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '9', 'menu_id' => '3', 'name' => 'add', 'route' => 'roles.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '10', 'menu_id' => '3', 'name' => 'edit', 'route' => 'roles.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '12', 'menu_id' => '3', 'name' => 'delete', 'route' => 'roles.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '13', 'menu_id' => '5', 'name' => 'add', 'route' => 'network.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '14', 'menu_id' => '5', 'name' => 'edit', 'route' => 'network.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '15', 'menu_id' => '5', 'name' => 'delete', 'route' => 'network.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '16', 'menu_id' => '5', 'name' => 'status', 'route' => 'network.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '20', 'menu_id' => '12', 'name' => 'home-update', 'route' => 'home.update', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '21', 'menu_id' => '12', 'name' => 'highlight-add', 'route' => 'highlight.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '22', 'menu_id' => '12', 'name' => 'highlight-edit', 'route' => 'highlight-edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '23', 'menu_id' => '12', 'name' => 'highlight-status', 'route' => 'highlight.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '24', 'menu_id' => '12', 'name' => 'highlight-delete', 'route' => 'highlight.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '25', 'menu_id' => '23', 'name' => 'add', 'route' => 'clients.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '26', 'menu_id' => '23', 'name' => 'edit', 'route' => 'clients.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '27', 'menu_id' => '23', 'name' => 'status', 'route' => 'clients.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '28', 'menu_id' => '23', 'name' => 'delete', 'route' => 'clients.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '29', 'menu_id' => '23', 'name' => 'import', 'route' => 'import.clients', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '30', 'menu_id' => '23', 'name' => 'import-add', 'route' => 'import.clients.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '31', 'menu_id' => '23', 'name' => 'import-edit', 'route' => 'import.clients.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '32', 'menu_id' => '23', 'name' => 'import-delete', 'route' => 'import.clients.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '33', 'menu_id' => '26', 'name' => 'add', 'route' => 'faq.category.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '34', 'menu_id' => '26', 'name' => 'edit', 'route' => 'faq.category.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '35', 'menu_id' => '26', 'name' => 'status', 'route' => 'faq.category.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '36', 'menu_id' => '26', 'name' => 'delete', 'route' => 'faq.category.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '37', 'menu_id' => '29', 'name' => 'add', 'route' => 'faq.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '38', 'menu_id' => '29', 'name' => 'edit', 'route' => 'faq.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '39', 'menu_id' => '29', 'name' => 'status', 'route' => 'faq.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '40', 'menu_id' => '29', 'name' => 'delete', 'route' => 'faq.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '41', 'menu_id' => '28', 'name' => 'add', 'route' => 'blog.category.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '42', 'menu_id' => '28', 'name' => 'edit', 'route' => 'blog.category.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '43', 'menu_id' => '28', 'name' => 'status', 'route' => 'blog.category.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '44', 'menu_id' => '28', 'name' => 'delete', 'route' => 'blog.category.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '45', 'menu_id' => '30', 'name' => 'add', 'route' => 'blog.post.create', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '46', 'menu_id' => '30', 'name' => 'edit', 'route' => 'blog.post.edit', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '47', 'menu_id' => '30', 'name' => 'featured', 'route' => 'blog.post.featured', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '48', 'menu_id' => '30', 'name' => 'status', 'route' => 'blog.post.status', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '49', 'menu_id' => '30', 'name' => 'delete', 'route' => 'blog.post.destroy', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '50', 'menu_id' => '2', 'name' => 'settings', 'route' => 'users.settings', 'created_at' => $date, 'updated_at' => $date),
            array('id' => '51', 'menu_id' => '22', 'name' => 'edit', 'route' => 'seo.edit', 'created_at' => $date, 'updated_at' => $date)
        );

        Permission::insert($um_permissions);
    }
}
