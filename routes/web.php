<?php

use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminCareerController;
use App\Http\Controllers\AdminCompanyController;
use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\AdminMedicalEnquiriesController;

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

Route::get('/', [AdminController::class, 'siteHomePage'])->name('site.home');

Route::get('/about', [AdminController::class, 'about'])->name('site.about');
Route::get('/gallerys', [AdminController::class, 'gallery'])->name('site.gallerys');
Route::get('/contact', [AdminController::class, 'contact'])->name('site.contact');
Route::post('/contactstore', [AdminController::class, 'storeContact'])->name('storeContact')->middleware('throttle:5,1');

Route::get('/services', [AdminController::class, 'services'])->name('site.services');
Route::get('/medical-enquiries', [AdminController::class, 'medicalEnquiries'])->name('site.medical-enquiries');
Route::get('/portal-login', [AdminController::class, 'portalLogin'])->name('site.portal-login');
Route::get('/qualified-person', [AdminController::class, 'qualifiedPerson'])->name('site.qualified-person');
Route::get('/rp-rpi', [AdminController::class, 'rpRpi'])->name('site.rp-rpi');
Route::get('/mia', [AdminController::class, 'mia'])->name('site.mia');
Route::get('/wda-gdp', [AdminController::class, 'wdaGdp'])->name('site.wda-gdp');
Route::get('/gmp-gdp-compliance-remediation', [AdminController::class, 'gmpGdpComplianceRemediation'])->name('site.gmp-gdp-compliance-remediation');
Route::get('/regulatory', [AdminController::class, 'regulatory'])->name('site.regulatory');
Route::get('/pharmacovigilance', [AdminController::class, 'pharmacovigilance'])->name('site.pharmacovigilance');
Route::get('/licencing', [AdminController::class, 'licencing'])->name('site.licencing');
Route::get('/product-development-co-development', [AdminController::class, 'productDevelopmentCoDevelopment'])->name('site.product-development-co-development');
Route::get('/gmp-gdp-iso-auditing', [AdminController::class, 'gmpGdpIsoAuditing'])->name('site.gmp-gdp-iso-auditing');
Route::get('/our-management', [AdminController::class, 'ourManagement'])->name('site.our-management');
Route::get('/careers', [AdminController::class, 'career'])->name('site.career');
Route::post('/careerstore', [AdminController::class, 'storeCareer'])->name('storeCareer')->middleware('throttle:5,1');
Route::post('/enquiriestore', [AdminController::class, 'storeEnquiries'])->name('storeEnquiries')->middleware('throttle:5,1');

Route::get('/load-services', function () {
    return view('sections.services');
});


//  for admin registration below comment uncomment karvi and above auth.login ne comment karvi
// Route::get('/', function () {
//     return view('welcome');
// });
// Auth::routes();

// Route::get('/logout', 'Auth\LoginController@logout');

Route::get('/admin/login', function () {
    // return view('auth.login');
    return redirect('/portal-login');
})->name('admin.login');
Route::post('/login', [AdminController::class, 'login'])->name('login');
Route::get('/logout', [AdminController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['auth', 'usersession']], function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin');

    Route::get('/profile/{id}', [AdminController::class, 'profiledit'])->name('profile.edit');
    Route::post('/profile/update', [AdminController::class, 'profileUpdate'])->name('profile.update');

    Route::get("admin/company", [AdminCompanyController::class, 'index'])->name('admin.company.index');
    Route::get('admin/company/create', [AdminCompanyController::class, 'create'])->name('admin.company.create');
    Route::post('admin/company/store', [AdminCompanyController::class, 'store'])->name('admin.company.store');
    Route::get('admin/company/edit/{id}', [AdminCompanyController::class, 'edit'])->name('admin.company.edit');
    Route::patch('admin/company/update/{id}', [AdminCompanyController::class, 'update'])->name('admin.company.update');
    Route::get('admin/company/destroy/{id}', [AdminCompanyController::class, 'destroy'])->name('admin.company.destroy');
    Route::post("admin/company/active", [AdminCompanyController::class, 'statusUpdate'])->name('admin.company.active');

    Route::get("admin/album", [AdminGalleryController::class, 'index'])->name('admin.album.index');
    Route::get('admin/album/create', [AdminGalleryController::class, 'create'])->name('admin.album.create');
    Route::post('admin/album/store', [AdminGalleryController::class, 'store'])->name('admin.album.store');
    Route::get('admin/album/edit/{id}', [AdminGalleryController::class, 'edit'])->name('admin.album.edit');
    Route::patch('admin/album/update/{id}', [AdminGalleryController::class, 'update'])->name('admin.album.update');
    Route::get('admin/album/destroy/{id}', [AdminGalleryController::class, 'destroy'])->name('admin.album.destroy');
    Route::post("admin/album/active", [AdminGalleryController::class, 'statusUpdate'])->name('admin.album.active');

    Route::get("admin/contact", [AdminContactController::class, 'index'])->name('admin.contact.index');
    Route::get('admin/contact/create', [AdminContactController::class, 'create'])->name('admin.contact.create');
    Route::post('admin/contact/store', [AdminContactController::class, 'store'])->name('admin.contact.store');
    Route::get('admin/contact/edit/{id}', [AdminContactController::class, 'edit'])->name('admin.contact.edit');
    Route::patch('admin/contact/update/{id}', [AdminContactController::class, 'update'])->name('admin.contact.update');
    Route::get('admin/contact/destroy/{id}', [AdminContactController::class, 'destroy'])->name('admin.contact.destroy');
    Route::post("admin/contact/active", [AdminContactController::class, 'statusUpdate'])->name('admin.contact.active');
    Route::post('/admin/contact/bulk-delete', [AdminContactController::class, 'bulkDelete'])->name('admin.contact.bulkDelete');

    Route::get("admin/career", [AdminCareerController::class, 'index'])->name('admin.career.index');
    Route::get('admin/career/create', [AdminCareerController::class, 'create'])->name('admin.career.create');
    Route::post('admin/career/store', [AdminCareerController::class, 'store'])->name('admin.career.store');
    Route::get('admin/career/edit/{id}', [AdminCareerController::class, 'edit'])->name('admin.career.edit');
    Route::patch('admin/career/update/{id}', [AdminCareerController::class, 'update'])->name('admin.career.update');
    Route::get('admin/career/destroy/{id}', [AdminCareerController::class, 'destroy'])->name('admin.career.destroy');
    Route::post("admin/career/active", [AdminCareerController::class, 'statusUpdate'])->name('admin.career.active');
    Route::post('/admin/career/bulk-delete', [AdminCareerController::class, 'bulkDelete'])->name('admin.career.bulkDelete');

    Route::get("admin/medical_enquiries", [AdminMedicalEnquiriesController::class, 'index'])->name('admin.medical_enquiries.index');
    Route::get('admin/medical_enquiries/create', [AdminMedicalEnquiriesController::class, 'create'])->name('admin.medical_enquiries.create');
    Route::post('admin/medical_enquiries/store', [AdminMedicalEnquiriesController::class, 'store'])->name('admin.medical_enquiries.store');
    Route::get('admin/medical_enquiries/edit/{id}', [AdminMedicalEnquiriesController::class, 'edit'])->name('admin.medical_enquiries.edit');
    Route::patch('admin/medical_enquiries/update/{id}', [AdminMedicalEnquiriesController::class, 'update'])->name('admin.medical_enquiries.update');
    Route::get('admin/medical_enquiries/destroy/{id}', [AdminMedicalEnquiriesController::class, 'destroy'])->name('admin.medical_enquiries.destroy');
    Route::post("admin/medical_enquiries/active", [AdminMedicalEnquiriesController::class, 'statusUpdate'])->name('admin.medical_enquiries.active');
    Route::post('/admin/medical_enquiries/bulk-delete', [AdminMedicalEnquiriesController::class, 'bulkDelete'])->name('admin.medical_enquiries.bulkDelete');
});

//Clear Cache facade value:
Route::get('/admin/clear-cache', function () {
    Artisan::call('cache:clear');
    return '<h1>Cache facade value cleared</h1>';
});

//Reoptimized class loader:
Route::get('/admin/optimize', function () {
    Artisan::call('optimize');
    return '<h1>Reoptimized class loader</h1>';
});

//Route cache:
Route::get('/admin/route-cache', function () {
    Artisan::call('route:cache');
    return '<h1>Routes cached</h1>';
});

//Clear Route cache:
Route::get('/admin/route-clear', function () {
    Artisan::call('route:clear');
    return '<h1>Route cache cleared</h1>';
});

//Clear View cache:
Route::get('/admin/view-clear', function () {
    Artisan::call('view:clear');
    return '<h1>View cache cleared</h1>';
});

//Clear Config cache:
Route::get('/admin/config-cache', function () {
    Artisan::call('config:cache');
    return '<h1>Clear Config cleared</h1>';
});
