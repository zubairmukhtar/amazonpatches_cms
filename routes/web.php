<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

const cms = 'CMS\\';
const auth = 'Auth\\';

//auth middlware and user stats
// userStatus checks to see if the person is active or not
// session work
Route::group(['middleware' => ['auth', 'userStatus', 'lastLogin', 'optimizeImages']], function () {

    //     .oooooo.   ooo        ooooo  .oooooo..o
    //     d8P'  `Y8b  `88.       .888' d8P'    `Y8
    //    888           888b     d'888  Y88bo.
    //    888           8 Y88. .P  888   `"Y8888o.
    //    888           8  `888'   888       `"Y88b
    //    `88b    ooo   8    Y     888  oo     .d8P
    //     `Y8bood8P'  o8o        o888o 8""88888P'

    //here lies cms routesasdasdas
    Route::post('logout', auth . 'LoginController@logout')->name('logout');

    Route::namespace(cms)->group(function () {

        // blank page
        Route::get('/', 'DashboardController@empty')->name('empty');

        //Datatables ajax
        Route::get('/users/datatable', 'UsersController@datatable')->name('users.datatable');
        Route::get('/roles/datatable', 'RoleController@datatable')->name('roles.datatable');
        Route::get('/networks/datatable', 'NetworkController@datatable')->name('network.datatable');
        Route::get('/categoryfaq/datatable', 'FAQCategoryController@datatable')->name('faq.category.datatable');
        Route::get('/faq/datatable', 'FAQController@datatable')->name('faq.datatable');
        Route::get('/blogcategory/datatable', 'BlogCategoryController@datatable')->name('blog.category.datatable');
        Route::get('/blog/post/datatable', 'PostController@datatable')->name('blog.post.datatable');
        Route::get('/clients/datatable', 'ClientsController@datatable')->name('clients.datatable');
        Route::get('import/clients/datatable', 'ImportClientsController@datatable')->name('import.clients.datatable');
        Route::get('services/datatable', 'ServicesController@Datatable')->name('services.datatable');
        Route::get('/team/datatable', 'TeamController@datatable')->name('team.datatable');
        Route::get('/our-client/datatable', 'OurClientsController@datatable')->name('client.datatable');
        Route::get('/pages/about/datatable', 'AboutController@Datatable')->name('about.datatable');
        Route::get('/team-category', "CategoryController@datatable")->name('category.datatable');
        Route::get('/project/datatable', "ProjectController@datatable")->name('project.datatable');
        Route::get('/orders/datatable', 'OrderController@datatable')->name('order.datatable');
        Route::get('customer/datatable', 'CustomerController@datatable')->name('customer.datatable');
        Route::get('free-download/datatable', 'FreeDownloadController@datatable')->name('freedownload.datatable');
        Route::get('digitizing/datatable', 'DigitizingController@datatable')->name('digitizing.datatable');
        Route::get('vector/datatable', 'VectorController@datatable')->name('vector.datatable');
        Route::get('patches/datatable', 'PatchesController@datatable')->name('patches.datatable');
        Route::get('/messages/datatable', "DigitizingInboxController@datatable")->name("message.datatable");
        Route::get('vector/inbox/datatable', "VectorInboxController@datatable")->name("vector.inbox.datatable");
        Route::get('ppatches/inbox/datatable', "PatchesInboxController@datatable")->name("patches.inbox.datatable");
        Route::get('quote/digitizing/datatable', 'DigitizingQuoteController@datatable')->name('digitizing.quote.datatable');
        Route::get('quote/inbox/digitizing/datatable', 'DigitizingQuoteInboxController@datatable')->name('digitizing.quote.inbox.datatable');
        Route::get('quote/vector/datatable', 'VectorQuoteController@datatable')->name('vector.quote.datatable');
        Route::get('quote/patches/datatable', 'PatchesQuoteController@datatable')->name('patches.quote.datatable');
        Route::get('product/datatable', 'ProductController@datatable')->name('product.datatable');
        Route::get('product/option/datatable', 'ProductOptionController@datatable')->name('product.option.datatable');
        Route::get('contact/datatable', 'ContactController@datatable')->name('contact.datatable');
        Route::get('product/topsection/datatable', 'ProductTopSetionController@datatable')->name('product.topsection.datatable');
        Route::get('/pages/resource/datatable', 'ResourceController@datatable')->name('resource.datatable');

        
        Route::get('downloads/{id}/files/digitizing', 'DigitizingInboxController@download')->name('downloads.inbox');
        Route::get('downloads/{id}/files/vector', 'VectorInboxController@download')->name('downloads.vector');
        
        Route::get('quote/inbox/{id}/digitizing/download', 'DigitizingQuoteInboxController@download')->name('digitizing.quote.inbox.downloads');
        Route::get('downloads/{id}/files/patches', 'PatchesInboxController@download')->name('downloads.patches.inbox');

        Route::get('/pages/datatable', 'ContentPageController@datatable')->name('content.datatable');
        Route::get('/seo/datatable', 'SEOController@datatable')->name('seo.datatable');
        Route::get('slider/datatable', 'SliderController@datatable')->name('slider.datatable');

        // Ajax Gets Validation
        Route::get('/users/validater/{id}', 'UsersController@validater')->name('users.validater');
        Route::get('/roles/validater/{id}', 'RoleController@validater')->name('roles.validater');
        Route::get('/networks/validater/{id}', "NetworkController@validater")->name('network.validater');
        Route::get('/categoryfaq/validater/{id}', "FAQCategoryController@validater")->name('faq.category.validater');
        Route::get('/blogcategory/validater/{id}', "BlogCategoryController@validater")->name('blog.category.validater');
        Route::get('/blog/post/validater/{id}', 'PostController@validater')->name('blog.post.validater');
    });

    // permission middlware
    //checks to see if the user has persmission or not

    // menuStatus middlware
    // check to see if the menus on the right hand sides are active
    Route::group(['middleware' => ['permission', 'menuStatus']], function () {
        Route::namespace(cms)->group(function () {

            // dashboard
            Route::get('/dashboard', 'DashboardController@index')->name('dashboard');

            //users
            Route::get('/users', 'UsersController@index')->name('users');
            Route::get('/users/create', 'UsersController@create')->name('users.create');
            Route::post('/users/store', 'UsersController@store')->name('users.store');
            Route::get('/users/{user}/edit', 'UsersController@edit')->name('users.edit');
            Route::put('/users/{user}/update', 'UsersController@update')->name('users.update');
            Route::patch('/users/status', 'UsersController@status')->name('users.status');
            Route::delete('/users/destroy', 'UsersController@destroy')->name('users.destroy');

            // User Self Settings
            Route::get('/users/settings', 'UsersController@settings')->name('users.settings');
            Route::patch('/users/settings', 'UsersController@patch')->name('users.settings');

            //users
            Route::get('/roles', 'RoleController@index')->name('roles');
            Route::get('/roles/create', 'RoleController@create')->name('roles.create');
            Route::post('/roles/store', 'RoleController@store')->name('roles.store');
            Route::get('/roles/{role}/edit', 'RoleController@edit')->name('roles.edit');
            Route::put('/roles/{role}/update', 'RoleController@update')->name('roles.update');
            Route::delete('/roles/destroy', 'RoleController@destroy')->name('roles.destroy');

            //logs
            Route::get('/log/user', 'LogController@userindex')->name('log.user');
            Route::post('/log/userget', 'LogController@userget')->name('log.userget');
            Route::get('/log/actions', 'LogController@actionindex')->name('log.action');
            Route::post('/log/actionsget', 'LogController@actionget')->name('log.actionget');
            //reports
            Route::get('/reports/report', 'ReportsController@index')->name('reports');
            Route::post('/reports/report', 'ReportsController@report')->name('reports');

            //Network
            Route::get('/networks', "NetworkController@index")->name('network');
            Route::get('/networks/add', "NetworkController@create")->name('network.create');
            Route::post('/networks/add', "NetworkController@store")->name('network.store');
            Route::get('/networks/{network}/edit', "NetworkController@edit")->name('network.edit');
            Route::put('/networks/{network}/edit', "NetworkController@update")->name('network.update');
            Route::patch('/networks/status', "NetworkController@status")->name('network.status');
            Route::delete('/networks/destroy', "NetworkController@destroy")->name('network.destroy');

            //Project
            Route::get('/project', "ProjectController@index")->name('project');
            Route::get('/project/add', "ProjectController@create")->name('project.create');
            Route::post('/project/add', "ProjectController@store")->name('project.store');
            Route::get('/project/{project}/edit', "ProjectController@edit")->name('project.edit');
            Route::put('/project/{project}/edit', "ProjectController@update")->name('project.update');
            Route::patch('/project/status', "ProjectController@status")->name('project.status');
            Route::delete('/project/destroy', "ProjectController@destroy")->name('project.destroy');

            Route::get('customer/view', 'CustomerController@index')->name('customer');
            Route::get('customer/{webCustomer}/edit', 'CustomerController@edit')->name('customer.edit');
            Route::post('customer/{webCustomer}/update', 'CustomerController@update')->name('customer.update');
            Route::delete('customer/destroy', 'CustomerController@destroy')->name('customer.destroy');
            Route::delete('customer/destroy\all', 'CustomerController@destroyAll')->name('customer.destroyall');
            Route::get('/customer/{webCustomer}/show/', 'CustomerController@show')->name('customer.show');
            Route::patch('customer/status', 'CustomerController@status')->name('customer.status');

            Route::get('free-download/', 'FreeDownloadController@index')->name('freedownload');
            Route::get('free-download/add', 'FreeDownloadController@create')->name('freedownload.create');
            Route::post('free-download/add', 'FreeDownloadController@store')->name('freedownload.store');
            Route::get('free-download/{freedownload}/edit', 'FreeDownloadController@edit')->name('freedownload.edit');
            Route::put('free-download/{freedownload}/update', 'FreeDownloadController@update')->name('freedownload.update');
            Route::delete('free-download/destroy', 'FreeDownloadController@destroy')->name('freedownload.destroy');


            Route::get('digitizing/order/{digitizing}/view/', 'DigitizingController@show')->name('digitizing.show');
            Route::post('digitizing/price', 'DigitizingController@digitizingPrice')->name('digitizing.price');

            Route::get('digitizing/status', 'DigitizingController@status')->name('digitizing.status');
            Route::get('digitizing', 'DigitizingController@index')->name('digitizing');
            Route::post('digitizing/order/store', 'DigitizingController@SendMessage')->name('digitizing.send');

            Route::delete('digitizing/destroy', 'DigitizingController@destroy')->name('digitizing.destroy');
            Route::delete('digitizing/destroyall', 'DigitizingController@destroyall')->name('digitizing.destroyall');
            Route::get('digitizing/{digitizing}/edit', 'DigitizingController@edit')->name('digitizing.edit');
            Route::post('digitizing/order/{digitizing}/update', 'DigitizingController@update')->name('digitizing.update');
            Route::get('downloads/{id}/digitizing/files', 'DigitizingController@download')->name('digitizing.downloads');
            Route::get('downloads/{id}/digitizing/revision', 'DigitizingController@digitizingOrderRevision')->name('digitizing.revising.downloads');


            Route::get('vector', 'VectorController@index')->name('vector');
            Route::get('vector/{vector}/show/', 'VectorController@show')->name('vector.show');
            Route::delete('vector/destroy', 'VectorController@destroy')->name('vector.destroy');
            Route::delete('vector/destroyall', 'VectorController@destroyall')->name('vector.destroyall');
            Route::post('/vector/send', "VectorController@store")->name('vector.inbox.store');
            Route::get('vector/{vector}/edit', 'VectorController@edit')->name('vector.edit');
            Route::post('vector/order/{vector}/update', 'VectorController@update')->name('vector.update');
            Route::get('downloads/{id}/vector/files', 'VectorController@download')->name('vector.downloads');
            Route::post('vector/price', 'VectorController@vectorPrice')->name('vector.price');
            Route::get('downloads/{id}/vector/revision', 'VectorController@vectorDownloadRevision')->name('vector.downloads.revision');

            
            Route::get('patches', 'PatchesController@index')->name('patches');
            Route::get('patches/{patches}/show', 'PatchesController@show')->name('patches.show');
            Route::patch('patches/status', 'PatchesController@status')->name('patches.status');
            Route::delete('patches/destroy', 'PatchesController@destroy')->name('patches.destroy');
            Route::delete('patches/destroyall', 'PatchesController@destroyall')->name('patches.destroyall');
            Route::post('/patches/inbox/store', "PatchesController@sendToClientPatchesFiles")->name('patches.inbox.store');
            Route::get('patches/{patches}/edit', 'PatchesController@edit')->name('patches.edit');
            Route::post('patches/order/{patches}/update', 'PatchesController@update')->name('patches.update');
            Route::get('patches/{id}/files/downloads', 'PatchesController@download')->name('downloads.patch');
            Route::post('patches/price', 'PatchesController@patchesPrice')->name('patchecs.price');
            Route::get('downloads/{id}/patches/revision', 'PatchesController@dowloadOrderPatches')->name('patches.downloads.revision');
            Route::delete('/patches/inbox/delete', "PatchesInboxController@destory")->name("patches.inbox.destory");

            Route::get('patches', 'PatchesController@index')->name('patches');


            Route::get('/inbox', 'DigitizingInboxController@index')->name('inbox');
            Route::delete('/message/delete', "DigitizingInboxController@destroy")->name("message.delete");
            Route::get('/message/{inbox}/inbox/', 'DigitizingInboxController@show')->name('message.show');
            Route::post('/digitizing/inbox', 'DigitizingInboxController@getOrder')->name('message.getOrder');
            Route::get('/inbox/users', 'DigitizingInboxController@getUsers')->name('inbox.users');
            Route::get('/inbox/create', 'DigitizingInboxController@create')->name('inbox.create');
            Route::post('/indox/send', "DigitizingInboxController@SendInboxMessage")->name('inbox.send');
            Route::post('/send-to-client', "DigitizingInboxController@sendToClient")->name('inbox.sendtoclient');
            Route::get('contact', 'ContactController@index')->name('contact');
            Route::delete('contact/destroyAll', 'ContactController@destroyAll')->name('contact.destroyall');

            Route::get('vvector/inbox', 'VectorInboxController@index')->name('vector.inbox');
            Route::get('/vvector/{inbox}/inbox/', 'VectorInboxController@show')->name('vector.inbox.show');
            Route::get('/vvector/add', "VectorInboxController@create")->name('vector.inbox.create');
            Route::delete('/vvector/inbox/delete', "VectorInboxController@destory")->name("vector.inbox.delete");
            Route::post('/send-to-client-vector', 'VectorInboxController@sendToClientVector')->name('vector.inbox.send');


            Route::get('/ppatches/add', "PatchesInboxController@create")->name('patches.inbox.create');
            Route::post('/patches/send', "PatchesInboxController@store")->name('patches.send');
            Route::get('ppatches/{inbox}/inbox/', 'PatchesInboxController@show')->name('patches.inbox.show');
            Route::get('ppatches/inbox', 'PatchesInboxController@index')->name('patches.inbox');

            // digitizing quote 
            Route::get('quote/digitizing', 'DigitizingQuoteController@index')->name('digitizing.quote');
            Route::get('quote/digitizing/{digitizingQuote}/show', 'DigitizingQuoteController@show')->name('digitizing.quote.show');
            Route::delete('quote/digitizing/destroy', 'DigitizingQuoteController@destroy')->name('digitizing.quote.destroy');
            Route::post('quote/digitizing/store', 'DigitizingQuoteController@digitizingQuoteMessage')->name('digitizing.quote.message');
            Route::get('downloads/{id}/quote/digitizing', 'DigitizingQuoteController@download')->name('digitizing.quote.downloads');

           
              // vector quote
              Route::get('quote/vector/', 'VectorQuoteController@index')->name('vector.quote');
              Route::get('quote/vector/{vectorQuote}/show', 'VectorQuoteController@show')->name('vector.quote.show');
              Route::delete('quote/vector/destroy', 'VectorQuoteController@destroy')->name('vector.quote.destroy');
              Route::post('quote/vector/store', 'VectorQuoteController@digitizingQuoteMessage')->name('vector.quote.message');
              Route::get('downloads/{id}/quote/files', 'VectorQuoteController@download')->name('vector.quote.downloads');
              Route::post('quote/vector/send-to-client/store', 'VectorQuoteController@vectorQuoteMessage')->name('vector.quote.client');

              // pateches quote
              Route::get('quotes/patches/', 'PatchesQuoteController@index')->name('patches.quote');
              Route::get('quote/patches/{patchQuote}/show', 'PatchesQuoteController@show')->name('patches.quote.show');
              Route::delete('quote/patches/destroy', 'PatchesQuoteController@destroy')->name('patches.quote.destroy');
              Route::post('quote/patches/store', 'PatchesQuoteController@digitizingQuoteMessage')->name('patches.quote.message');
              Route::get('downloads/{id}/quote/patches', 'PatchesQuoteController@download')->name('patches.quote.downloads');
              Route::post('quote/patches/send-to-client', 'PatchesQuoteController@patchesQuoteSendToClient')->name('patches.quote.client');


            // digitizing quote inbox
            Route::get('quote/inbox/digitizing', 'DigitizingQuoteInboxController@index')->name('digitizing.quote.inbox');
            Route::get('qquote/digitizing/{digitizingQuoteInbox}/inbox/show', 'DigitizingQuoteInboxController@show')->name('digitizing.quote.inbox.show');
            Route::post('qquote/digitizing/inbox/store', 'DigitizingQuoteInboxController@digitizingQuoteInboxMessage')->name('digitizing.quote.inbox.message');

            Route::post('qquote/digitizing/quote/client/store', 'DigitizingQuoteInboxController@digitizingQuoteClient')->name('digitizing.quote.client');

            Route::delete('/destroy', 'DigitizingQuoteInboxController@destroy')->name('digitizing.quote.inbox.destroy');
           


            // //Product Category 
            // Route::get('prodcut/category', 'ProductCategoryController@index')->name('category');
            // Route::get('product/category/create', 'ProductCategoryController@create')->name('category.create');
            // Route::post('product/category/store', 'ProductCategoryController@store')->name('category.store');
            // Route::get('product/category/{webMenu}/edit', 'ProductCategoryController@edit')->name('category.edit');
            // Route::put('product/category/{webMenu}/update', 'ProductCategoryController@update')->name('category.update');
            // Route::patch('/project/category/status', "ProductCategoryController@status")->name('category.status');
            // Route::delete('/project/category/destroy', "ProductCategoryController@destroy")->name('category.destroy');

            // //category
            Route::get('/category', "CategoryController@index")->name('category');
            Route::get('/category/add', "CategoryController@create")->name('category.create');
            Route::post('/category/add', "CategoryController@store")->name('category.store');
            Route::get('/category/{category}/edit', "CategoryController@edit")->name('category.edit');
            Route::put('/category/{category}/edit', "CategoryController@update")->name('category.update');
            Route::patch('/category/status', "CategoryController@status")->name('category.status');
            Route::delete('/category/destroy', "CategoryController@destroy")->name('category.destroy');

            //order management 
            Route::get('/orders', 'OrderController@index')->name('order');
            Route::get('/orders/{order}/view/', 'OrderController@show')->name('order.view');
            Route::delete('/orders/delete', 'OrderController@destroy')->name('order.destroy');

            // FAQ Categories
            Route::get('/categoryfaq', "FAQCategoryController@index")->name('faq.category');
            Route::get('/categoryfaq/add', "FAQCategoryController@create")->name('faq.category.create');
            Route::post('/categoryfaq/add', "FAQCategoryController@store")->name('faq.category.store');
            Route::get('/categoryfaq/{category}/edit', "FAQCategoryController@edit")->name('faq.category.edit');
            Route::put('/categoryfaq/{category}/edit', "FAQCategoryController@update")->name('faq.category.update');
            Route::patch('/categoryfaq/status', "FAQCategoryController@status")->name('faq.category.status');
            Route::delete('/categoryfaq/destroy', "FAQCategoryController@destroy")->name('faq.category.destroy');

            // FAQ
            Route::get('/faq', "FAQController@index")->name('faq');
            Route::get('/faq/add', "FAQController@create")->name('faq.create');
            Route::post('/faq/add', "FAQController@store")->name('faq.store');
            Route::get('/faq/{faq}/edit', "FAQController@edit")->name('faq.edit');
            Route::put('/faq/{faq}/edit', "FAQController@update")->name('faq.update');
            Route::patch('/faq/status', "FAQController@status")->name('faq.status');
            Route::delete('/faq/destroy', "FAQController@destroy")->name('faq.destroy');

            //slider 
            Route::get('/slider', 'SliderController@index')->name('slider');
            Route::get('/slider/add', 'SliderController@create')->name('slider.create');
            Route::post('/slider/add', 'SliderController@store')->name('slider.store');
            Route::get('/slider/{cms}/edit', 'SliderController@edit')->name('slider.edit');
            Route::put('/slider/{cms}/update', 'SliderController@update')->name('slider.update');
            Route::patch('/slider/status', "SliderController@status")->name('slider.status');
            Route::delete('/slider/destroy', "SliderController@destroy")->name('slider.destroy');

            // Blog Category
            Route::get('/blogcategory', "BlogCategoryController@index")->name('blog.category');
            Route::get('/blogcategory/add', "BlogCategoryController@create")->name('blog.category.create');
            Route::post('/blogcategory/add', "BlogCategoryController@store")->name('blog.category.store');
            Route::get('/blogcategory/{category}/edit', "BlogCategoryController@edit")->name('blog.category.edit');
            Route::put('/blogcategory/{category}/edit', "BlogCategoryController@update")->name('blog.category.update');
            Route::patch('/blogcategory/status', "BlogCategoryController@status")->name('blog.category.status');
            Route::delete('/blogcategory/destroy', "BlogCategoryController@destroy")->name('blog.category.destroy');

            // post post
            Route::get('/blog/post', 'PostController@index')->name('blog.post');
            Route::get('/blog/post/create', 'PostController@create')->name('blog.post.create');
            Route::post('/blog/post/store', 'PostController@store')->name('blog.post.store');
            Route::get('/blog/post/{post}/edit', 'PostController@edit')->name('blog.post.edit');
            Route::put('/blog/post/{post}/update', 'PostController@update')->name('blog.post.update');
            Route::patch('/blog/post/status', 'PostController@status')->name('blog.post.status');
            Route::patch('/blog/post/featured', 'PostController@featured')->name('blog.post.featured');
            Route::delete('/blog/post/destroy', 'PostController@destroy')->name('blog.post.destroy');

            // clients
            Route::get('/clients', 'ClientsController@index')->name('clients');
            Route::get('/clients/create', 'ClientsController@create')->name('clients.create');
            Route::post('/clients/store', 'ClientsController@store')->name('clients.store');
            Route::get('/clients/{client}/edit', 'ClientsController@edit')->name('clients.edit');
            Route::put('/clients/{client}/update', 'ClientsController@update')->name('clients.update');
            Route::patch('/clients/status', 'ClientsController@status')->name('clients.status');
            Route::delete('/clients/destroy', 'ClientsController@destroy')->name('clients.destroy');

            // import clients
            Route::get('/import/clients', 'ImportClientsController@index')->name('import.clients');
            Route::get('/import/clients/create', 'ImportClientsController@create')->name('import.clients.create');
            Route::post('/import/clients/store', 'ImportClientsController@store')->name('import.clients.store');
            Route::get('/import/clients/{import}/edit', 'ImportClientsController@edit')->name('import.clients.edit');
            Route::put('/import/clients/{import}/update', 'ImportClientsController@update')->name('import.clients.update');
            Route::patch('/import/clients/{import}/upload', 'ImportClientsController@upload')->name('import.clients.upload');
            Route::patch('/import/clients/status', 'ImportClientsController@status')->name('import.clients.status');
            Route::delete('/import/clients/destroy', 'ImportClientsController@destroy')->name('import.clients.destroy');

            //Settings
            Route::get('settings', "SettingsController@index")->name('settings');
            Route::post('settings/update', "SettingsController@update")->name('settings.update');

            // Content Pages
            Route::get('pages', "ContentPageController@index")->name('content');
            Route::get('pages/rediredt/{menu}', "ContentPageController@redirect")->name('content.redirector');

            //SEO
            Route::get('seo', "SEOController@index")->name('seo');
            Route::get('seo/{menu}/edit', "SEOController@edit")->name('seo.edit');
            Route::put('seo/{menu}/edit', "SEOController@update")->name('seo.update');

            //CMS - home
            //home
            Route::get('/pages/home', 'HomeController@index')->name('home');

            Route::put('/pages/home/update', 'HomeController@homeUpdate')->name('home.update');

            Route::get('/pages/company', 'OurCompanyController@index')->name('our_company');
            Route::put('/pages/company/update', 'OurCompanyController@companyUpdate')->name('company.update');
            Route::put('/pages/company/vission/update', 'OurCompanyController@companyvisionUpdate')->name('company.vision.update');

            Route::get('/pages/product', 'ProductController@index')->name('product');
            Route::get('/pages/product/create', 'ProductController@create')->name('product.create');
            Route::post('/pages/product/add', 'ProductController@store')->name('product.store');
            Route::get('/pages/product/edit/{id}', 'ProductController@edit')->name('product.edit');
            Route::put('/pages/product/update/{id}', 'ProductController@update')->name('product.update');
            Route::delete('pages/product/destroy', 'ProductController@destroy')->name('product.destroy');
            Route::patch('/pages/product/status', 'ProductController@status')->name('product.status');
            Route::patch('/pages/product/featured', 'ProductController@featured')->name('product.featured');

            Route::get('/pages/product/option', 'ProductOptionController@index')->name('product');
            Route::get('/pages/product/option/create', 'ProductOptionController@create')->name('product.option.create');
            Route::post('/pages/product/option/add', 'ProductOptionController@store')->name('product.option.store');
            Route::get('/pages/product/option/edit/{id}', 'ProductOptionController@edit')->name('product.option.edit');
            Route::put('/pages/product/option/update/{id}', 'ProductOptionController@update')->name('product.option.update');
            Route::delete('pages/product/option/destroy', 'ProductOptionController@destroy')->name('product.option.destroy');
            Route::patch('/pages/product/option/status', 'ProductOptionController@status')->name('product.option.status');
        

            Route::get('/pages/product/top/section', 'ProductTopSetionController@index')->name('product.topsection');
            Route::get('/pages/product/top/section/create', 'ProductTopSetionController@create')->name('product.topsection.create');
            Route::post('/pages/product/top/section/add', 'ProductTopSetionController@store')->name('product.topsection.store');
            Route::get('/pages/product/top/section/edit/{id}', 'ProductTopSetionController@edit')->name('product.topsection.edit');
            Route::put('/pages/product/top/section/update/{id}', 'ProductTopSetionController@update')->name('product.topsection.update');
            Route::delete('pages/product/top/section/destroy', 'ProductTopSetionController@destroy')->name('product.topsection.destroy');
            Route::patch('/pages/product/top/section/status', 'ProductTopSetionController@status')->name('product.topsection.status');
            
            Route::get('/pages/resource', 'ResourceController@index')->name('resource');
            Route::get('/pages/resource/create', 'ResourceController@create')->name('resource.create');
            Route::post('/pages/resource/add', 'ResourceController@store')->name('resource.store');
            Route::get('/pages/resource/edit/{id}', 'ResourceController@edit')->name('resource.edit');
            Route::put('/pages/resource/update/{id}', 'ResourceController@update')->name('resource.update');
            Route::delete('pages/resource/destroy', 'ResourceController@destroy')->name('resource.destroy');
            Route::patch('/pages/resource/status', 'ResourceController@status')->name('resource.status');
        

            //home services
            Route::get('services', 'ServicesController@index')->name('services');
            Route::get('create', 'ServicesController@create')->name('services.create');
            Route::post('services/store', 'ServicesController@store')->name('services.store');
            Route::get('services/{services}/edit', 'ServicesController@edit')->name('services.edit');
            Route::put('services/{services}/update', 'ServicesController@update')->name('services.update');
            Route::patch('services/status', 'ServicesController@status')->name('services.status');
            Route::patch('services/feature', 'ServicesController@feature')->name('services.feature');
            Route::delete('services/destroy', 'ServicesController@destroy')->name('services.destroy');

            //home our team
            Route::get('team', 'TeamController@index')->name('team');
            Route::get('team/create', 'TeamController@create')->name('team.create');
            Route::post('team/store', 'TeamController@store')->name('team.store');
            Route::get('team/{team}/edit', 'TeamController@edit')->name('team.edit');
            Route::put('team/{team}/update', 'TeamController@update')->name('team.update');
            Route::patch('team/status', 'TeamController@status')->name('team.status');
            Route::patch('team/feature', 'TeamController@feature')->name('team.feature');
            Route::delete('team/destroy', 'TeamController@destroy')->name('team.destroy');

            //home Our client 
            Route::get('client', 'OurClientsController@index')->name('client');
            Route::get('client/create', 'OurClientsController@create')->name('client.create');
            Route::post('client/store', 'OurClientsController@store')->name('client.store');
            Route::get('client/{ourClient}/edit', 'OurClientsController@edit')->name('client.edit');
            Route::put('client/{ourClient}/update', 'OurClientsController@update')->name('client.update');
            Route::patch('client/status', 'OurClientsController@status')->name('client.status');
            Route::patch('client/feature', 'OurClientsController@feature')->name('client.feature');
            Route::delete('client/destroy', 'OurClientsController@destroy')->name('client.destroy');


            Route::get('/pages/about', 'AboutController@index')->name('about');

            Route::get('/pages/about/create', 'AboutController@Create')->name('about.create');
            Route::post('/pages/about/store', 'AboutController@Store')->name('about.store');
            Route::get('/pages/about/{cms}/edit', 'AboutController@Edit')->name('about.edit');
            Route::put('/pages/about/{cms}/update', 'AboutController@Update')->name('about.update');
            Route::patch('/pages/about/status', 'AboutController@Status')->name('about.status');
            Route::delete('/pages/about/destroy', 'AboutController@Destroy')->name('about.destroy');
        });
    });
});

// ooooo                              o8o
// `888'                              `"'
//  888          .ooooo.   .oooooooo oooo  ooo. .oo.
//  888         d88' `88b 888' `88b  `888  `888P"Y88b
//  888         888   888 888   888   888   888   888
//  888       o 888   888 `88bod8P'   888   888   888
// o888ooooood8 `Y8bod8P' `8oooooo.  o888o o888o o888o
//                        d"     YD
//                        "Y88888P'

//here lies cms login routes
Route::namespace(auth)->group(function () {
    // session work
    // special routes for fogetting session history
    Route::post('login/forget', 'SessionController@destroyAndLogin')->name('login.forget');

    Route::group(['middleware' => ['guest']], function () {

        // login route for cms start

        // Authentication Routes...
        Route::get('login', 'LoginController@showLoginForm')->name('login');
        Route::post('login', 'LoginController@checkTwoFactor')->name('login');

        Route::group(['middleware' => ['userStatus']], function () {
            // Two factor Authentication
            Route::get('verify', 'LoginController@verify')->name('verify');
            Route::post('verify', 'LoginController@validateTwoFactor')->name('verify');
        });

        // Password Reset Routes...
        Route::get('password/reset', 'ForgotPasswordController@showLinkRequestForm')->name('password.request');
        Route::post('password/email', 'ForgotPasswordController@sendResetLinkEmail')->name('password.email');
        Route::get('password/reset/{token}', 'ResetPasswordController@showResetForm')->name('password.reset');
        Route::post('password/reset', 'ResetPasswordController@reset');
        // login route for cms end

    });
});

Route::get('exzed/cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    return 'cache clear';
});
