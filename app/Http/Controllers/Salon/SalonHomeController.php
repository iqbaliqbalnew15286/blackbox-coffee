* Menampilkan halaman Tim Kami (Our Team).
     * Mengambil semua anggota tim.
     */
    public function teamPage()
    {
        // Ambil semua anggota tim
        $ourteams = OurTeam::all();

        // View: resources/views/pages/salon/team.blade.php (sesuai file yang kita buat)
        return view('pages.salon.team', compact('ourteams'));
    }
=======
    /**
     * Menampilkan halaman About.
     */
    public function aboutPage()
    {
        return view('pages.salon.about');
    }

    /**
     * Menampilkan halaman Tim Kami (Our Team).
     * Mengambil semua anggota tim.
     */
    public function ourTeamPage()
    {
        // Ambil semua anggota tim
        $ourteams = OurTeam::all();

        // View: resources/views/pages/salon/ourteam.blade.php
        return view('pages.salon.ourteam', compact('ourteams'));
    }
