<?php /* sidebar_fixed.php — mobile + desktop full text+icon sidebar */ ?>
<style>
:root{
    --sb-bg:#0b0e1a;
    --sb-surface:#111828;
    --sb-card:#16203a;
    --sb-border:rgb(255 255 255);
    --sb-accent:#4f6ef7;
    --sb-cyan:#22d3ee;
    --sb-text:#e2e8f0;
    --sb-muted:#ffffff;
    --sb-hover:rgba(79,110,247,0.12);
    --sb-active:rgba(79,110,247,0.2);
    --sb-red:#f87171;
    --sb-green:#4ade80;
    --sb-amber:#fbbf24;
}

/* ── Sidebar base ── */
.app-sidebar,[class*=sidebar-dark-]{
    background:var(--sb-bg)!important;
    border-right:1px solid var(--sb-border);
    width:245px;
    min-height:100vh;
}
.app-sidebar__overlay{background:rgba(0,0,0,0.6);}

/* ── Scrollbar ── */
.app-sidebar{overflow-y:auto;overflow-x:hidden;}
.app-sidebar::-webkit-scrollbar{width:3px;}
.app-sidebar::-webkit-scrollbar-track{background:transparent;}
.app-sidebar::-webkit-scrollbar-thumb{background:rgba(79,110,247,0.4);border-radius:10px;}

/* ── Brand ── */
.layout-navbar-fixed .wrapper .sidebar-dark-primary .brand-link:not([class*=navbar]){
    background:var(--sb-bg)!important;
    border-bottom:1px solid var(--sb-border);
    padding:13px 16px;
    box-shadow:none!important;
}

/* ── User panel ── */
.app-sidebar__user{
    display:flex;align-items:center;gap:10px;
    padding:13px 14px;margin:10px 10px 8px;
    background:var(--sb-card);
    border:1px solid var(--sb-border);
    border-radius:12px;cursor:default;
    transition:background .2s;
}
.app-sidebar__user:hover{background:rgba(79,110,247,0.1);}
.app-sidebar__user-avatar{
    width:40px;height:40px;border-radius:50%;
    border:2px solid var(--sb-accent);
    flex-shrink:0;object-fit:cover;
}
.app-sidebar__user-name{
    font-size:13px;font-weight:800;
    color:var(--sb-text);margin:0;
    cursor:pointer;letter-spacing:.3px;
    transition:color .2s;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.app-sidebar__user-name:hover{color:var(--sb-accent);}
.app-sidebar__user-designation{
    font-size:10px;margin:3px 0 0;
    background:rgba(79,110,247,0.18);
    color:#93b4ff;
    display:inline-block;padding:2px 9px;
    border-radius:20px;font-weight:700;
    letter-spacing:.3px;
}

/* ── Section label ── */
.sb-sec{
    font-size:9px;font-weight:700;
    letter-spacing:1.5px;text-transform:uppercase;
    color:var(--sb-muted);padding:14px 16px 5px;
    display:flex;align-items:center;gap:8px;
}
.sb-sec::after{content:'';flex:1;height:1px;background:var(--sb-border);}

/* ── Menu list ── */
.app-menu{padding:0 0 24px;list-style:none;margin:0;}

/* ── Menu item ── */
.app-menu__item{
    display:flex;align-items:center;gap:10px;
    margin:1px 8px;padding:9px 12px;
    border-radius:9px;
    color:var(--sb-muted)!important;
    font-size:13px;font-weight:700;
    text-decoration:none!important;
    border-left:2.5px solid transparent;
    transition:all .15s ease;
    cursor:pointer;
}
.app-menu__item:hover{
    background:var(--sb-hover);
    color:var(--sb-text)!important;
    border-left-color:rgba(79,110,247,0.5);
}
.app-menu__item.active{
    background:var(--sb-active)!important;
    color:#c7d7ff!important;
    border-left-color:var(--sb-accent);
}
.app-menu__item.active .app-menu__icon{color:var(--sb-cyan)!important;}

/* ── Icons ── */
.app-menu__icon{
    font-size:15px;color:#6b7fa8;
    width:22px;text-align:center;
    flex-shrink:0;transition:color .15s,transform .15s;
}
.app-menu__item:hover .app-menu__icon{color:var(--sb-accent)!important;transform:scale(1.1);}
.app-menu__item.active .app-menu__icon{transform:scale(1.1);}

/* ── Label — ALWAYS VISIBLE ── */
.app-menu__label{
    flex:1;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
    font-weight:700;
    font-size:13px;
    display:block !important;  /* force show on all screens */
}

/* ── Arrow for treeview ── */
.tree-arrow{
    margin-left:auto;
    font-size:11px;
    color:var(--sb-muted);
    transition:transform .25s ease;
    flex-shrink:0;
}
.sb-open>.app-menu__item .tree-arrow{transform:rotate(90deg);}

/* ── Treeview submenu ── */
.treeview-menu{
    list-style:none;
    margin:0 8px 4px 22px;
    padding:4px 0 2px;
    background:rgba(255,255,255,0.02);
    border-left:2px solid rgba(79,110,247,0.3);
    border-radius:0 6px 6px 0;
    overflow:hidden;
    max-height:0;
    transition:max-height .3s ease, opacity .2s ease;
    opacity:0;
}
.sb-open>.treeview-menu{
    max-height:600px;
    opacity:1;
}

/* ── Sub item ── */
.treeview-item{
    display:flex;align-items:center;gap:8px;
    padding:7px 12px;
    font-size:12.5px;font-weight:600;
    color:var(--sb-muted)!important;
    text-decoration:none!important;
    border-radius:6px;margin:1px 4px;
    transition:all .15s;
}
.treeview-item:hover{
    background:var(--sb-hover);
    color:var(--sb-text)!important;
    padding-left:14px;
}
.treeview-item.active{color:var(--sb-accent)!important;}
.treeview-item i{
    font-size:12px;
    color:rgba(79,110,247,0.5);
    flex-shrink:0;width:14px;
    transition:color .15s;
}
.treeview-item:hover i{color:var(--sb-accent);}

/* ── Badges ── */
.side-badge{
    font-size:9px;font-weight:700;
    padding:2px 7px;border-radius:20px;
    line-height:1.6;flex-shrink:0;
    letter-spacing:.3px;
    display:inline-block !important; /* always visible */
}
.sb-badge-blue{background:rgba(79,110,247,.18);color:#93b4ff;border:1px solid rgba(79,110,247,.3);}
.sb-badge-green{background:rgba(74,222,128,.15);color:#4ade80;border:1px solid rgba(74,222,128,.3);}
.sb-badge-red{background:rgba(248,113,113,.15);color:#f87171;border:1px solid rgba(248,113,113,.3);}
.sb-badge-amber{background:rgba(251,191,36,.15);color:#fbbf24;border:1px solid rgba(251,191,36,.3);}
.sb-badge-cyan{background:rgba(34,211,238,.15);color:#22d3ee;border:1px solid rgba(34,211,238,.3);}

/* count inside treeview */
.treeview-item .sb-count{
    margin-left:auto;font-size:9px;font-weight:700;
    padding:1px 6px;border-radius:10px;
    background:rgba(79,110,247,.2);color:#93b4ff;
}

/* ── Logout ── */
.sb-logout .app-menu__icon{color:rgba(248,113,113,.5)!important;}
.sb-logout:hover{background:rgba(248,113,113,.1)!important;border-left-color:var(--sb-red)!important;color:var(--sb-red)!important;}
.sb-logout:hover .app-menu__icon{color:var(--sb-red)!important;}

/* ── Header bar ── */
.app-header,.app-header__logo{
    background:linear-gradient(90deg,#0f1629 0%,#1a2a50 100%)!important;
    box-shadow:0 1px 0 var(--sb-border)!important;
}

/* ── MOBILE FIX — text + icon dono dikhao ── */
@media(max-width:768px){
    .app-sidebar{
        width:100% !important;
        max-width:260px;
    }

    /* TEXT VISIBLE on mobile */
    .app-menu__label{
        display:block !important;
        font-size:13px !important;
        font-weight:700 !important;
    }

    /* Section labels visible */
    .sb-sec{
        display:flex !important;
        font-size:9px;
        padding:12px 14px 4px;
    }

    /* Badges visible */
    .side-badge{
        display:inline-block !important;
    }

    /* Menu item — left aligned with icon+text */
    .app-menu__item{
        justify-content:flex-start !important;
        padding:10px 12px;
        gap:10px;
        font-size:13px;
        font-weight:700;
    }

    /* Icon size */
    .app-menu__icon{
        font-size:15px !important;
        width:22px !important;
        margin:0 !important;
        flex-shrink:0;
    }

    /* Arrow visible for treeview */
    .tree-arrow{
        display:inline-block !important;
        font-size:11px;
    }

    /* Sub items */
    .treeview-item{
        padding:8px 12px;
        font-size:12.5px;
        font-weight:600;
    }

    /* Touch-friendly tap targets */
    .app-menu__item, .treeview-item{
        min-height:42px;
    }
}
</style>

<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">

  <!-- User Panel -->
  <div class="app-sidebar__user">
    <img class="app-sidebar__user-avatar"
         src="<?php echo ($userdata['pic']) ? $userdata['pic'] : rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/includes/dashboard/k2.png'; ?>"
         alt="User">
    <div style="min-width:0;flex:1">
      <p onclick="copyAnchorText(event)" class="app-sidebar__user-name"><?php echo strtoupper($userdata['username']); ?></p>
      <p class="app-sidebar__user-designation"><?php echo strtoupper($userdata['usertype']); ?></p>
    </div>
  </div>

  <ul class="app-menu">

    <!-- MAIN -->
    <div class="sb-sec">Main</div>
    <li>
      <a class="app-menu__item <?php echo ($current_page=='dashboard.php')?'active':'';?>" href="dashboard">
        <i class="app-menu__icon fa fa-dashboard"></i>
        <span class="app-menu__label">Dashboard</span>
      </a>
    </li>

    <!-- USER MANAGE -->
    <?php if(in_array($userdata['usertype'],['mainadmin','supdistributor','distributor'])): ?>
    <div class="sb-sec">Users</div>
    <li class="treeview <?php echo in_array($current_page,['add_new_user.php','transfer_userid.php','listofusers.php'])?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,['add_new_user.php','transfer_userid.php','listofusers.php'])?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-users"></i>
        <span class="app-menu__label">User Manage</span>
        <span class="side-badge sb-badge-green">New</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <li><a class="treeview-item" href="add_new_user"><i class="fa fa-user-plus"></i>Add New User</a></li>
        <li><a class="treeview-item" href="list_of_users"><i class="fa fa-list"></i>List of Users<span class="sb-count"><?php echo getTotalUserCount();?></span></a></li>
        <?php if($userdata['usertype']=='mainadmin'): ?>
        <li><a class="treeview-item" href="transfer_userid"><i class="fa fa-exchange"></i>Transfer UserID</a></li>
        <li><a class="treeview-item" href="list_of_paywait"><i class="fa fa-clock-o"></i>List of Paywait<span class="sb-count"><?php echo getTotalpaywait();?></span></a></li>
        <li><a class="treeview-item" href="whitelabel"><i class="fa fa-plus-circle"></i>Create SubAdmin</a></li>
        <li><a class="treeview-item" href="listwhitelabel"><i class="fa fa-sitemap"></i>List of SubAdmin</a></li>
        <?php endif;?>
      </ul>
    </li>
    <?php endif;?>

    <!-- NSDL eKYC -->
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service")||strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")): ?>
    <div class="sb-sec">e-KYC</div>
    <?php $ekycPages=['list_of_ekyc_pan_card.php','ekyc_transaction_status.php','aadhar_linking_pan_check.php','extension_setup_process.php','esign_new_pan_card.php','ekyc_pan_status.php','csf_ekyc_correction.php'];?>
    <li class="treeview <?php echo in_array($current_page,$ekycPages)?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,$ekycPages)?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-id-card"></i>
        <span class="app-menu__label">NSDL e-KYC</span>
        <span class="side-badge sb-badge-green">e-KYC</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <li><a class="treeview-item" href="nsdlpancard"><i class="fa fa-fingerprint"></i>New PAN eKYC</a></li>
  
        <li><a class="treeview-item" href="nsdlekycpanhistory"><i class="fa fa-list"></i>List of PAN Card<span class="sb-count"><?php echo $totalCount;?></span></a></li>
    
        <?php if($userdata['usertype']=='mainadmin'): ?>
        <li><a class="treeview-item" href="nsdlekycpanhistory"><i class="fa fa-table"></i>eKYC Total List</a></li>
        <?php endif;?>
      </ul>
    </li>
    
    <?php endif;?>


    <!-- NSDL PAAM -->
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL PAAM Services")||strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")): ?>
    <div class="sb-sec">NSDL PAN</div>
    <?php $nsdlPages=['new_pan_request.php','csf_pan_request.php','pan_card_history.php','new_objection_request.php','csf_objection_request.php','new_pan_card.php','list_of_pan_card.php','csf_pan_card.php'];?>
    <li class="treeview <?php echo in_array($current_page,$nsdlPages)?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,$nsdlPages)?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-id-card-o"></i>
        <span class="app-menu__label">NSDL Services</span>
        <span class="side-badge sb-badge-red">PAAM</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <?php if($userdata['usertype']!='mainadmin'): ?>
        <li><a class="treeview-item" href="new_pan_card"><i class="fa fa-plus-circle"></i>New PAN Card</a></li>
        <li><a class="treeview-item" href="csf_pan_card"><i class="fa fa-edit"></i>CSF PAN Card</a></li>
        <li><a class="treeview-item" href="list_of_pan_card"><i class="fa fa-list"></i>List of PAN Card<span class="sb-count"><?php echo $totalCount;?></span></a></li>
        <li><a class="treeview-item" href="uploads/Form 93.pdf" target="_blank"><i class="fa fa-file-pdf-o"></i>New PAN Form PDF</a></li>
        <li><a class="treeview-item" href="uploads/FormCR.pdf" target="_blank"><i class="fa fa-file-pdf-o"></i>Correction Form PDF</a></li>
        <li><a class="treeview-item" href="uploads/PAN NOTARY 1+2.pdf" target="_blank"><i class="fa fa-file-pdf-o"></i>PAN Notary PDF</a></li>
        <?php else: ?>
        <li><a class="treeview-item" href="new_pan_request"><i class="fa fa-inbox"></i>New PAN Req<span class="sb-count"><?php echo pennewnsdlpancardcount();?></span></a></li>
        <li><a class="treeview-item" href="csf_pan_request"><i class="fa fa-inbox"></i>CSF PAN Req<span class="sb-count"><?php echo pencsfnsdlpancardcount();?></span></a></li>
        <li><a class="treeview-item" href="pan_card_history"><i class="fa fa-history"></i>PAN Card History</a></li>
        <li><a class="treeview-item" href="new_objection_request"><i class="fa fa-exclamation-circle"></i>New Objection<span class="sb-count"><?php echo objnewnsdlpancardcount();?></span></a></li>
        <li><a class="treeview-item" href="csf_objection_request"><i class="fa fa-exclamation-circle"></i>CSF Objection<span class="sb-count"><?php echo objcsfnsdlpancardcount();?></span></a></li>
        <?php endif;?>
      </ul>
    </li>
    <?php endif;?>

<!-- NSDL eKYC Server 2 -->
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service")||strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")): ?>
    <div class="sb-sec">e-KYC Server</div>
    <?php $ekycPages2=['list_of_ekyc_pan_card_2.php','ekyc_transaction_status_2.php','esign_new_pan_card_2.php','ekyc_pan_status_2.php'];?>
    <li class="treeview <?php echo in_array($current_page,$ekycPages2)?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,$ekycPages2)?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-id-card"></i>
        <span class="app-menu__label">NSDL - e-KYC</span>
        <span class="side-badge sb-badge-green">Server 2</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <li><a class="treeview-item" href="nsdlpancard_2"><i class="fa fa-fingerprint"></i>New PAN eKYC</a></li>
  
        <li><a class="treeview-item" href="nsdlekycpanhistory_2"><i class="fa fa-list"></i>List of PAN Card</a></li>
        <?php if(in_array($userdata['usertype'],['mainadmin','supdistributor','distributor'])): ?>
        <li><a class="treeview-item" href="nsdl2_rates"><i class="fa fa-percent"></i>Commission Setup</a></li>
        <?php endif;?>
    
        <?php if($userdata['usertype']=='mainadmin'): ?>
        <li><a class="treeview-item" href="nsdlekycpanhistory_2"><i class="fa fa-table"></i>eKYC Total List</a></li>
        <?php endif;?>
      </ul>
    </li>
    <?php endif;?>
    
<div class="sb-sec">Recharge Services</div>
<li class="treeview">
  <a class="app-menu__item" href="javascript:void(0)" data-sb-toggle>
    <i class="app-menu__icon fa fa-mobile"></i>
    <span class="app-menu__label">Mobile Recharge</span>
    <i class="tree-arrow fa fa-chevron-right"></i>
  </a>
  <ul class="treeview-menu">
    <li><a class="treeview-item" href="recharge.php"><i class="fa fa-bolt"></i>Mobile Recharge</a></li>
    <li><a class="treeview-item" href="recharge_history.php"><i class="fa fa-list"></i>Recharge History</a></li>
  </ul>
</li>
<!-- GST SERVICES SECTION -->
<div class="sb-sec">GST Services</div>
<li class="treeview">
  <a class="app-menu__item" href="javascript:void(0)" data-sb-toggle>
    <i class="app-menu__icon fa fa-file-text"></i>
    <span class="app-menu__label">GST Registration</span>
    <i class="tree-arrow fa fa-chevron-right"></i>
  </a>
  <ul class="treeview-menu">
    <li><a class="treeview-item" href="gst_registration.php"><i class="fa fa-plus-circle"></i>New GST Registration</a></li>
    <li><a class="treeview-item" href="gst_list.php"><i class="fa fa-list"></i>List of GST Registration</a></li>
  </ul>
</li>
   <!-- PAN MODULE -->
<div class="sb-sec">PAN Services</div>

<li>
  <a class="app-menu__item" href="aadhar_linking_pan_check.php">
    <i class="app-menu__icon fa fa-search"></i>
    <span class="app-menu__label">PAN Find</span>
    <span class="side-badge sb-badge-green">Instant</span>
  </a>
</li>
    <div class="sb-sec">UTI Services</div>
    <?php $utiPages=['uti_activate.php','uti_psa.php','uti_coupon.php','uti_rates.php'];?>
    <li class="treeview <?php echo in_array($current_page,$utiPages)?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,$utiPages)?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-ticket"></i>
        <span class="app-menu__label">UTI Coupon</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <li><a class="treeview-item" href="uti_activate"><i class="fa fa-power-off"></i>Service Activation</a></li>
        <li><a class="treeview-item" href="uti_psa"><i class="fa fa-user-plus"></i>PSA Account</a></li>
        <li><a class="treeview-item" href="uti_coupon"><i class="fa fa-shopping-cart"></i>Buy Coupon &amp; History</a></li>
        <?php if(in_array($userdata["usertype"],["mainadmin","supdistributor","distributor"])): ?>
        <li><a class="treeview-item" href="uti_rates"><i class="fa fa-percent"></i>Coupon Price Setup</a></li>
        <?php endif;?>
      </ul>
    </li>

    <!-- WALLET -->
    <div class="sb-sec">Finance</div>
    <?php $walletPages=['wallet_total_record.php','pending_payment.php','add_payment_option.php','list_pay_option.php','list_of_wallet.php','add_wallet.php','add_wallet3.php'];?>
    <li class="treeview <?php echo in_array($current_page,$walletPages)?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,$walletPages)?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-rupee"></i>
        <span class="app-menu__label">Wallet Manage</span>
        <span class="side-badge sb-badge-amber">₹</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <?php if($userdata['usertype']!='mainadmin'): ?>
        <li><a class="treeview-item" href="add_wallet"><i class="fa fa-plus-circle"></i>Online Wallet</a></li>
        <li><a class="treeview-item" href="add_wallet3"><i class="fa fa-qrcode"></i>QR Pay (DigiKolkata)</a></li>
        <li><a class="treeview-item" href="add_wallet2.php"><i class="fa fa-qrcode"></i>Offline Pay</a></li>
        <li><a class="treeview-item" href="list_of_wallet"><i class="fa fa-list"></i>List of Wallet</a></li>
        <?php else: ?>
        <li><a class="treeview-item" href="pending_payment"><i class="fa fa-clock-o"></i>Pending Payment<span class="sb-count"><?php echo paymentreqcount();?></span></a></li>
        <li><a class="treeview-item" href="add_payment_option"><i class="fa fa-plus"></i>Add Payment Option</a></li>
        <li><a class="treeview-item" href="list_pay_option"><i class="fa fa-list"></i>Payment Options</a></li>
        <li><a class="treeview-item" href="wallet_total_record"><i class="fa fa-database"></i>All Wallet Records</a></li>
        <?php endif;?>
      </ul>
    </li>

<!-- CONTACT SERVICE DROPDOWN MENU -->
<div class="sb-sec">Contact Service</div>
<li class="treeview">
  <a class="app-menu__item" href="javascript:void(0)" data-sb-toggle>
    <i class="app-menu__icon fa fa-phone"></i>
    <span class="app-menu__label">Contact Service</span>
    <i class="tree-arrow fa fa-chevron-right"></i>
  </a>
  <ul class="treeview-menu">
    <!-- 1. Incometax Help -->
    <li>
      <a class="treeview-item" href="tel:+912027218080" style="display: block; line-height: 1.4;">
        <i class="fa fa-headphones"></i> 1. Incometax Help
        <br><span style="padding-left: 20px; font-weight: bold; color: #ff5252;">+912027218080</span>
      </a>
    </li>

    <!-- 2. Mrpanseva Help -->
    <li>
      <a class="treeview-item" href="tel:+918473928302" style="display: block; line-height: 1.4;">
        <i class="fa fa-headphones"></i> 2. Mrpanseva help
        <br><span style="padding-left: 20px; font-weight: bold; color: #ff5252;">+918473928302</span>
      </a>
    </li>
  </ul>
</li>

<!-- TOOLS SERVICE DROPDOWN MENU -->
<div class="sb-sec">Tools Service</div>
<li class="treeview">
  <a class="app-menu__item" href="javascript:void(0)" data-sb-toggle>
    <i class="app-menu__icon fa fa-wrench"></i>
    <span class="app-menu__label">Tools Service</span>
    <i class="tree-arrow fa fa-chevron-right"></i>
  </a>
  <ul class="treeview-menu">
    <!-- 1. Photo Signature Resize -->
    <li>
      <a class="treeview-item" href="nsdl_esign_photo_sign_resize_tools.php" target="_blank" rel="noreferrer">
        <i class="fa fa-image"></i>1. Photo Signature Resize
      </a>
    </li>

    <!-- 2. Photo Signature Resize Tools (UTI) -->
    <li>
      <a class="treeview-item" href="uti_photo_signature_resize_tools.php" target="_blank" rel="noreferrer">
        <i class="fa fa-link"></i>2. Photo Signature Resize Tools
      </a>
    </li>

    <!-- 3. PAN Aadhaar Status -->
    <li>
      <a class="treeview-item" href="https://quicko.com/tools/check-pan-aadhaar-link-status" target="_blank" rel="noreferrer">
        <i class="fa fa-link"></i>3. PAN Aadhaar Status
      </a>
    </li>

    <!-- 4. New PAN Form PDF -->
    <li>
      <a class="treeview-item" href="https://eformvle.com/new-pan-card-form-pdf-filled.php" target="_blank" rel="noopener noreferrer">
        <i class="fa fa-file-pdf-o"></i>4. New PAN Form PDF
        <span class="side-badge sb-badge-red" style="float: right;">eForm PDF</span>
      </a>
    </li>

    <!-- 5. PAN Correction PDF -->
    <li>
      <a class="treeview-item" href="https://eformvle.com/pan-correction-form-fillable.php" target="_blank">
        <i class="fa fa-file-pdf-o"></i>5. PAN Correction PDF
        <span class="side-badge sb-badge-blue" style="float: right;">PDF</span>
      </a>
    </li>

    <!-- 6. PAN Status -->
    <li>
      <a class="treeview-item <?php echo (isset($current_page) && $current_page=='pan_status_check.php')?'active':'';?>" href="pan_status_check">
        <i class="fa fa-check-circle-o"></i>6. PAN Status
      </a>
    </li>

    <!-- 7. PAN Parcel Track -->
    <li>
      <a class="treeview-item <?php echo (isset($current_page) && $current_page=='pan_card_parcel_track.php')?'active':'';?>" href="pan_card_parcel_track">
        <i class="fa fa-truck"></i>7. PAN Parcel Track
      </a>
    </li>
  </ul>
</li>

<!-- IMPORTANT LINK DROPDOWN MENU -->
<div class="sb-sec">Important Link</div>
<li class="treeview">
  <a class="app-menu__item" href="javascript:void(0)" data-sb-toggle>
    <i class="app-menu__icon fa fa-link"></i>
    <span class="app-menu__label">Important Link</span>
    <i class="tree-arrow fa fa-chevron-right"></i>
  </a>
  <ul class="treeview-menu">
    <!-- NSDL e-pan Download Link -->
    <li>
      <a class="treeview-item" href="https://onlineservices.proteantech.in/paam/requestAndDownloadEPAN.html" target="_blank" rel="noreferrer">
        <i class="fa fa-download"></i> Nsdl e-pan Download Link
      </a>
    </li>

    <!-- Aadhaar to Pan Link -->
    <li>
      <a class="treeview-item" href="https://eportal.incometax.gov.in/iec/foservices/#/pre-login/bl-link-aadhaar" target="_blank" rel="noreferrer">
        <i class="fa fa-link"></i> Aadhaar to pan link
      </a>
    </li>

    <!-- Aadhaar Pan Link Status -->
    <li>
      <a class="treeview-item" href="https://eportal.incometax.gov.in/iec/foservices/#/pre-login/link-aadhaar-status" target="_blank" rel="noreferrer">
        <i class="fa fa-check-circle-o"></i> Aadhaar pan link Status
      </a>
    </li>
  </ul>
</li>

    <!-- SUPPORT -->
    <div class="sb-sec">Support</div>
    <?php $cmpPages=['add_complaint.php','list_of_complaint.php','list_of_all_complaint.php'];?>
    <li class="treeview <?php echo in_array($current_page,$cmpPages)?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,$cmpPages)?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-comments-o"></i>
        <span class="app-menu__label">Complaints</span>
        <span class="side-badge sb-badge-red">Help</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <?php if($userdata['usertype']!='mainadmin'): ?>
        <li><a class="treeview-item" href="add_complaint"><i class="fa fa-plus-circle"></i>Add Complaint</a></li>
        <li><a class="treeview-item" href="list_of_complaint"><i class="fa fa-list"></i>My Complaints<span class="sb-count"><?php echo complaintscount();?></span></a></li>
        <?php else: ?>
        <li><a class="treeview-item" href="list_of_all_complaint"><i class="fa fa-list"></i>All Complaints<span class="sb-count"><?php echo complaintscount();?></span></a></li>
        <?php endif;?>
      </ul>
    </li>
    <li>
      <a class="app-menu__item <?php echo ($current_page=='help_tutorials.php')?'active':'';?>" href="help_tutorials">
        <i class="app-menu__icon fa fa-question-circle"></i>
        <span class="app-menu__label">Help Tutorials</span>
      </a>
    </li>

    <!-- ADMIN SETTINGS -->
    <?php if($userdata['usertype']=='mainadmin'): ?>
    <div class="sb-sec">Admin</div>
    <?php $sysPages=['settings.php','custom_analytics.php','add_notification.php','slider_upload.php','api_key_setup.php','db_migration.php'];?>
    <li class="treeview <?php echo in_array($current_page,$sysPages)?'sb-open':'';?>">
      <a class="app-menu__item <?php echo in_array($current_page,$sysPages)?'active':'';?>" href="javascript:void(0)" data-sb-toggle>
        <i class="app-menu__icon fa fa-cog"></i>
        <span class="app-menu__label">System Manage</span>
        <span class="side-badge sb-badge-red">Admin</span>
        <i class="tree-arrow fa fa-chevron-right"></i>
      </a>
      <ul class="treeview-menu">
        <li><a class="treeview-item" href="settings"><i class="fa fa-sliders"></i>Web Settings</a></li>
        <li><a class="treeview-item" href="add_notification"><i class="fa fa-bell"></i>Add Notification</a></li>
        <li><a class="treeview-item" href="slider_upload"><i class="fa fa-image"></i>Upload Slider</a></li>
        <li><a class="treeview-item" href="help_tutorials_manage"><i class="fa fa-book"></i>Help Tutorial Content</a></li>
        <li><a class="treeview-item" href="custom_analytics"><i class="fa fa-bar-chart"></i>Custom Analytics</a></li>
        <li><a class="treeview-item" href="api_key_setup"><i class="fa fa-key"></i>API Key Setup</a></li>
        <li><a class="treeview-item" href="db_migration"><i class="fa fa-database"></i>Database Migration</a></li>
      </ul>
    </li>
    <?php endif;?>

    <!-- LOGOUT -->
    <div class="sb-sec" style="margin-top:6px"></div>
    <li>
      <a class="app-menu__item sb-logout <?php echo ($current_page=='logout.php')?'active':'';?>" href="logout">
        <i class="app-menu__icon fa fa-sign-out"></i>
        <span class="app-menu__label">Logout</span>
      </a>
    </li>

  </ul>
</aside>

<script>
(function(){
  function initSidebar(){
    document.querySelectorAll('[data-sb-toggle]').forEach(function(trigger){
      trigger.addEventListener('click',function(e){
        e.preventDefault();
        var li = this.closest('.treeview');
        if(!li) return;
        var isOpen = li.classList.contains('sb-open');
        document.querySelectorAll('.treeview.sb-open').forEach(function(el){
          el.classList.remove('sb-open');
        });
        if(!isOpen) li.classList.add('sb-open');
      });
    });
  }
  if(document.readyState==='loading'){
    document.addEventListener('DOMContentLoaded', initSidebar);
  } else {
    initSidebar();
  }
})();
</script>