<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModulesController extends Controller
{
    public $data = [];

    public function __construct() {
        
    }


    public function index()
    {
        $this->data['page_title'] = 'Login';
        return view('pages.guest.login', $this->data);
    }

    public function registration()
    {
        $this->data['page_title'] = 'Register';
        return view('pages.guest.registration', $this->data);
    }

    public function individual_registration()
    {
        $this->data['page_title'] = 'Individual Registration';
        return view('pages.guest.individual_registration', $this->data);
    }
    
    public function authorized_registration()
    {
        $this->data['page_title'] = 'Authorized Registration';
        return view('pages.guest.authorized_registration', $this->data);
    }
    
    public function company_registration()
    {
        $this->data['page_title'] = 'Company Registration';
        return view('pages.guest.company_registration', $this->data);
    }


    public function dashboard()
    {
        $this->data['page_title'] = 'Dashboard';
        return view('pages.authenticated.dashboard', $this->data);
    }

    public function tc_application()
    {
        $this->data['page_title'] = 'TC Application';
        return view('pages.authenticated.applications.tc', $this->data);
    }

    public function accepted_application()
    {
        $this->data['page_title'] = 'Accepted Application';
        return view('pages.authenticated.applications.accepted', $this->data);
    }
    
    public function on_going_application()
    {
        $this->data['page_title'] = 'On-Going Application';
        return view('pages.authenticated.applications.on_going', $this->data);
    }

    public function pending_application()
    {
        $this->data['page_title'] = 'Pending Application';
        return view('pages.authenticated.applications.pending', $this->data);
    }

    public function cancelled_application()
    {
        $this->data['page_title'] = 'Cancelled Application';
        return view('pages.authenticated.applications.cancelled', $this->data);
    }
}