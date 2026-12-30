<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tim_teknis_pengadaan_model extends CI_Model
{
    /**
     * Daftar pegawai yang mempunyai akun Tim Teknis (role 6),
     * termasuk pegawai yang belum ditugaskan ke paket mana pun.
     */
    public function get_tim_teknis()
    {
        $this->db->select("
            mu.id_manajemen_user,
            mu.username,
            mu.sts_aktif,
            p.id_pegawai,
            p.nip,
            p.nama_pegawai,
            p.email,
            p.id_departemen,
            d.nama_departemen,
            COUNT(DISTINCT tt.id_rup) AS jumlah_paket
        ", false);
        $this->db->from('tbl_manajemen_user mu');
        $this->db->join('tbl_pegawai p', 'p.id_pegawai = mu.id_pegawai', 'inner');
        $this->db->join('tbl_departemen d', 'd.id_departemen = p.id_departemen', 'left');
        $this->db->join('tbl_tim_teknis tt', 'tt.id_manajemen_user = mu.id_manajemen_user', 'left');
        $this->db->where('mu.role', 6);
        $this->db->group_by(array(
            'mu.id_manajemen_user',
            'mu.username',
            'mu.sts_aktif',
            'p.id_pegawai',
            'p.nip',
            'p.nama_pegawai',
            'p.email',
            'p.id_departemen',
            'd.nama_departemen'
        ));
        $this->db->order_by('p.nama_pegawai', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Daftar paket (tbl_rup) yang ditugaskan kepada satu akun Tim Teknis.
     */
    public function get_paket_by_tim_teknis($id_manajemen_user)
    {
        $this->db->distinct();
        $this->db->select("
            r.id_rup,
            r.kode_rup,
            r.nama_rup,
            r.tahun_rup,
            r.total_pagu_rup,
            tt.role_tim_teknis
        ");
        $this->db->from('tbl_tim_teknis tt');
        $this->db->join('tbl_rup r', 'r.id_rup = tt.id_rup', 'inner');
        $this->db->where('tt.id_manajemen_user', (int) $id_manajemen_user);
        $this->db->order_by('r.tahun_rup', 'DESC');
        $this->db->order_by('r.kode_rup', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Validasi bahwa akun yang diminta memang mempunyai role Tim Teknis.
     */
    public function get_tim_teknis_by_id($id_manajemen_user)
    {
        return $this->db
            ->select('id_manajemen_user')
            ->from('tbl_manajemen_user')
            ->where('id_manajemen_user', (int) $id_manajemen_user)
            ->where('role', 6)
            ->get()
            ->row();
    }
}
