<?php
	// Yang digunakan
	function mgetChild($s_id_menu){
        $ci = &get_instance();
        $s_group_code = $ci->session->userdata('s_id_group_user');
        $sql = $ci->db->select("TMD.s_nama_menu,TMD.s_url_menu")
        ->from('tm_acl TMA')
        //->join('td_menu_child TMD','TMD.s_id_menu_child = TMA.s_id_menu')
        ->join('td_menu_child TMD','TMD.s_id_menu_child = TMA.s_id_menu_child')
        ->where('TMA.s_id_menu',$s_id_menu)
        ->where("TMA.s_group_code",$s_group_code)
        ->where("TMA.n_is_allow_id_menu_child",1)
        //->where("TMA.s_id_menu_child !=",0)
        ->where("TMD.n_istatus",1)
        //->group_by("TMD.s_nama_menu,TMD.s_url_menu")
        ->order_by("TMD.n_ordering","ASC")
        ->get();
        return $sql;
    }
	
	function mGetSupervisor($s_supervisor){
		$ci = &get_instance();
        $ci->db->select("tmu.s_nama_user");
        $ci->db->from("tm_user tmu");
        $ci->db->where("tmu.s_id_user",$s_supervisor);
        $ci->db->where("tmu.n_istatus = '1'");
        $query = $ci->db->get();
        $ret = $query->row();
		if(!empty($ret)){
			$s_nama_user = $ret->s_nama_user;
			return $s_nama_user;
		}
    }
	
	function mgetSubMenu($s_id_menu){
        $ci = &get_instance();
        $sql = $ci->db->select('TMD.s_nama_menu,TMD.s_url_menu,TMD.n_istatus,TMD.s_id_menu_child,TM.s_id_menu')
        ->from('tm_menu TM')
        ->join('td_menu_child TMD','TM.s_id_menu = TMD.s_id_menu')
        ->where('TM.s_id_menu = TMD.s_id_menu')
        ->where("TMD.s_id_menu = '$s_id_menu'")
        ->where("TMD.n_istatus = '1'")
        ->where("TM.n_have_child = '1'")
        ->get();
        return $sql;
    }
	
	function mgetPreTest($s_id_user){
        $ci = &get_instance();
        $ci->db->select("tmsuu.score");
        $ci->db->from("tm_status_ujian_user tmsuu");
        $ci->db->where("tmsuu.s_id_user",$s_id_user);
        $ci->db->where("tmsuu.s_id_jenis_ujian",1);
        $query = $ci->db->get();
        $ret = $query->row();
		if(!empty($ret)){
			$score = $ret->score;
			return $score;
		}else{
			$score = 0;
			return $score;

		}
    }
	
	function mgetPostTest($s_id_user){
        $ci = &get_instance();
        $ci->db->select("tmsuu.score");
        $ci->db->from("tm_status_ujian_user tmsuu");
        $ci->db->where("tmsuu.s_id_user",$s_id_user);
        $ci->db->where("tmsuu.s_id_jenis_ujian",2);
        $query = $ci->db->get();
        $ret = $query->row();
        if(!empty($ret)){
			$score = $ret->score;
			return $score;
		}else{
			$score = 0;
			return $score;

		}
    }
	
	function mgetRemidialTest($s_id_user){
        $ci = &get_instance();
        $ci->db->select("tmsuu.score");
        $ci->db->from("tm_status_ujian_user tmsuu");
        $ci->db->where("tmsuu.s_id_user",$s_id_user);
        $ci->db->where("tmsuu.s_id_jenis_ujian",3);
        $query = $ci->db->get();
        $ret = $query->row();
        if(!empty($ret)){
			$score = $ret->score;
			return $score;
		}else{
			$score = 0;
			return $score;

		}
    }
	
	function mgetLevelUjian($s_id_user){
        $ci = &get_instance();
        $ci->db->select("
			tmsuu.s_id_level_materi,
			tmlm.s_desc");
        $ci->db->from("tm_status_ujian_user tmsuu");
        $ci->db->join("tm_level_materi tmlm","tmlm.s_id_level_materi = tmsuu.s_id_level_materi");
        $ci->db->where("tmsuu.s_id_user",$s_id_user);
        $query = $ci->db->get();
        $ret = $query->row();
        if(!empty($ret)){
			$s_desc = $ret->s_desc;
			return $s_desc;
		}else{
			$s_desc = 0;
			return $s_desc;

		}
    }
	// End Yang digunakan
	
	

    function mgetStatusTmMenu($s_id_menu,$s_group_code){
        $ci = &get_instance();
        $sql = $ci->db->select('COUNT(*) AS jumlah')
        ->from('tm_acl TMA')
        ->where("TMA.s_group_code = '$s_group_code'")
        ->where("TMA.s_id_menu = '$s_id_menu'")
        ->where("TMA.n_is_allow_id_menu",1)
        ->get();
        return $sql;
    }
    
    
    
    function mgetStatusTmAcl($s_id_menu_child,$s_group_code){
        $ci = &get_instance();
        $sql = $ci->db->select('COUNT(*) AS jumlah')
        ->from('tm_acl TMA')
        ->where("TMA.s_group_code = '$s_group_code'")
        ->where("TMA.s_id_menu_child = '$s_id_menu_child'")
        ->where("TMA.n_is_allow_id_menu_child",1)
        ->where("TMA.n_istatus = '1'")
        ->get();
        return $sql;
    }
    
    function mgetTotalSiteVisit($s_id_inspection_class2){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_site_visit");
        $ci->db->where("s_id_inspection_class",$s_id_inspection_class2);
        $ci->db->where("s_created_by",$s_username);
        $ci->db->where("n_istatus",1);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Get total Findings NCF
    function mgetTotalFindings($s_id_inspection_class2){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_site_visit tv");
        $ci->db->join("th_non_compliance_findings thn","thn.s_id_site_visit = tv.s_id_site_visit");
        $ci->db->where("tv.s_id_inspection_class",$s_id_inspection_class2);
        $ci->db->where("tv.s_created_by",$s_username);
        $ci->db->where("tv.n_istatus",1);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Get total Respons Findings NCF
    function mgetResponsFindings($s_id_inspection_class2){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_site_visit tv");
        $ci->db->join("th_non_compliance_findings thn","thn.s_id_site_visit = tv.s_id_site_visit");
        $ci->db->join("th_ncf_feedback tcf","tcf.s_id_ncf = thn.s_id_ncf");
        $ci->db->where("tv.s_id_inspection_class",$s_id_inspection_class2);
        $ci->db->where("tv.s_created_by",$s_username);
        $ci->db->where("tv.n_istatus",1);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Get total Open Findings NCF
    function mgetOpenFindings($s_id_inspection_class2){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_site_visit tv");
        $ci->db->join("th_non_compliance_findings thn","thn.s_id_site_visit = tv.s_id_site_visit");
        $ci->db->where("tv.s_id_inspection_class",$s_id_inspection_class2);
        $ci->db->where("tv.s_created_by",$s_username);
        $ci->db->where("thn.n_istatus !=",3);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Hitung total kunjungan Site Per Region
    function mgetRegionVisit($region_id){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $tgl_awal = $ci->session->userdata('tgl_awal');
        $tgl_akhir = $ci->session->userdata('tgl_akhir');
        $s_id_inspection_class = $ci->session->userdata('s_id_inspection_class');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_site_visit tv");
        $ci->db->where("tv.s_id_inspection_class",$s_id_inspection_class);
        $ci->db->where("tv.n_id_region",$region_id);
        if(!empty($tgl_awal)){
        $ci->db->where("tv.s_visit_date >=",$tgl_awal);
        }
        if(!empty($tgl_akhir)){
        $ci->db->where("tv.s_visit_date <=",$tgl_akhir);
        }
        $ci->db->where("tv.s_created_by",$s_username);
        $ci->db->where("tv.n_istatus",1);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Hitung total Finding Site Per Region
    function mgetFindingPerVisit($region_id){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $tgl_awal = $ci->session->userdata('tgl_awal');
        $tgl_akhir = $ci->session->userdata('tgl_akhir');
        $s_id_inspection_class = $ci->session->userdata('s_id_inspection_class');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_site_visit tv");
        $ci->db->join("th_non_compliance_findings thn","thn.s_id_site_visit = tv.s_id_site_visit");
        $ci->db->where("tv.s_id_inspection_class",$s_id_inspection_class);
        $ci->db->where("tv.n_id_region",$region_id);
        $ci->db->where("tv.s_created_by",$s_username);
        $ci->db->where("thn.s_created_on >=",$tgl_awal." 00:00:00");
        $ci->db->where("thn.s_created_on <=",$tgl_akhir." 23:59:59");
        $ci->db->where("tv.n_istatus",1);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Hitung total Auditee Per Region
    function mgetAuditeePerRegion($region_id){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $tgl_awal = $ci->session->userdata('tgl_awal');
        $tgl_akhir = $ci->session->userdata('tgl_akhir');
        $s_id_address_to = $ci->session->userdata('s_id_address_to');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_site_visit tv");
        $ci->db->join("th_non_compliance_findings thn","thn.s_id_site_visit = tv.s_id_site_visit");
        $ci->db->where("thn.s_id_address_to",$s_id_address_to);
        $ci->db->where("tv.n_id_region",$region_id);
        if(!empty($tgl_awal)){
        $ci->db->where("tv.s_visit_date >=",$tgl_awal);
        }
        if(!empty($tgl_akhir)){
        $ci->db->where("tv.s_visit_date <=",$tgl_akhir);
        }
        $ci->db->where("tv.s_created_by",$s_username);
        $ci->db->where("tv.n_istatus",1);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }

    // Hitung total Finding Region per Auditee
    function mGetAuditeeFindings($s_id_address_to){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $tgl_awal_finding = $ci->session->userdata('tgl_awal_finding');
        $tgl_akhir_finding = $ci->session->userdata('tgl_akhir_finding');
        $s_id_inspection_class = $ci->session->userdata('s_id_inspection_class');
        $ci->db->select("count(*) as jumlah");
        $ci->db->from("th_non_compliance_findings thn");
        $ci->db->where("thn.s_id_address_to",$s_id_address_to);
        $ci->db->where("thn.s_created_by",$s_username);
        $ci->db->where("thn.s_created_on >=",$tgl_awal_finding." 00:00:00");
        $ci->db->where("thn.s_created_on <=",$tgl_akhir_finding." 23:59:59");
        $ci->db->where("thn.n_istatus",1);
        $query = $ci->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Hitung total Finding Site per Auditee
    function mGetAuditeePerSite($s_id_address_to){
        $ci = &get_instance();
        $s_username = $ci->session->userdata('s_username');
        $tgl_awal_finding = $ci->session->userdata('tgl_awal_finding');
        $tgl_akhir_finding = $ci->session->userdata('tgl_akhir_finding');
        $s_id_inspection_class = $ci->session->userdata('s_id_inspection_class');
        $ci->db->select("tv.s_site_id");
        $ci->db->from("th_non_compliance_findings thn");
        $ci->db->join("th_site_visit tv","thn.s_id_site_visit = tv.s_id_site_visit");
        $ci->db->where("thn.s_id_address_to",$s_id_address_to);
        $ci->db->where("thn.s_created_by",$s_username);
        $ci->db->where("thn.s_created_on >=",$tgl_awal_finding." 00:00:00");
        $ci->db->where("thn.s_created_on <=",$tgl_akhir_finding." 23:59:59");
        $ci->db->where("thn.n_istatus",1);
        $ci->db->group_by("tv.s_site_id");
        $query = $ci->db->get();
        $jumlah = $query->num_rows();
        //$jumlah = $ret->jumlah;

        return $jumlah;
    }
    
    // Get Completition Date
    function mGetCompDate($s_id_ncf){
        $n_istatus = array('1','3','4');
        $ci = &get_instance();
        $s_id_ncf2 = $ci->enc->defog($s_id_ncf);
        $s_username = $ci->session->userdata('s_username');
        $tgl_awal_finding = $ci->session->userdata('tgl_awal_finding');
        $tgl_akhir_finding = $ci->session->userdata('tgl_akhir_finding');
        $s_id_inspection_class = $ci->session->userdata('s_id_inspection_class');
        $ci->db->select("tcf.s_completion_date");
        $ci->db->from("th_ncf_feedback tcf");
        $ci->db->where("tcf.s_id_ncf",$s_id_ncf2);
        $ci->db->where_in("tcf.n_istatus",$n_istatus);
        $query = $ci->db->get();
        $count = $query->num_rows();
        if($count > 0){
            $get_s_completion_date = $query->row();
            $s_completion_date = $get_s_completion_date->s_completion_date;
            return $s_completion_date;
        }else{
            $s_completion_date = "-";
            return $s_completion_date;
        }
    }