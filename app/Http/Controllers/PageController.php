<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    /**
     * Display icons page
     *
     * @return \Illuminate\View\View
     */
    public function icons()
    {
        $menus = $this->load_menus();
        return view('pages.icons')->with(compact('menus'));
    }

    /**
     * Display maps page
     *
     * @return \Illuminate\View\View
     */
    public function maps()
    {
        $menus = $this->load_menus();
        return view('pages.maps')->with(compact('menus'));
    }

    /**
     * Display tables page
     *
     * @return \Illuminate\View\View
     */
    public function tables()
    {
        $menus = $this->load_menus();
        return view('pages.tables')->with(compact('menus'));
    }

    /**
     * Display notifications page
     *
     * @return \Illuminate\View\View
     */
    public function notifications()
    {
        $menus = $this->load_menus();
        return view('pages.notifications')->with(compact('menus'));
    }

    /**
     * Display rtl page
     *
     * @return \Illuminate\View\View
     */
    public function rtl()
    {
        $menus = $this->load_menus();
        return view('pages.rtl')->with(compact('menus'));
    }

    /**
     * Display typography page
     *
     * @return \Illuminate\View\View
     */
    public function typography()
    {
        $menus = $this->load_menus();
        return view('pages.typography')->with(compact('menus'));
    }

    /**
     * Display upgrade page
     *
     * @return \Illuminate\View\View
     */
    public function upgrade()
    {
        $menus = $this->load_menus();
        return view('pages.upgrade')->with(compact('menus'));
    }
}
