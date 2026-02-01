id',
        'isi_feedback',
        'tanggal_feedback'
    ];

    protected $casts = [
        'tanggal_feedback' => 'datetime'
    ];

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
                                                                                                                                                                                                        