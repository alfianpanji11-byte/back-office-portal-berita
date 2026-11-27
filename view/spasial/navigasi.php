<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="<?= $route->asset; ?>/dashboard/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE</span>
    </a>
    
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img class="img-circle elevation-2" alt="User Image" src="https://img.icons8.com/clouds/100/000000/user-male-circle.png"/>
        </div>
        <div class="info text-capitalize">
            <a href="../user/priview?request=" class="d-block">
              Admin
            </a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="../home/index" class="nav-link">
              <i class="fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>

          <!-- <li class="nav-item">
            <a href="../backup/form" class="nav-link">
              <i class="fa fa-database"></i>
              <p>
                Backup
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="../backup/form" class="nav-link">
              <i class="fa fa-database"></i>
              <p>
                Laporan Bulanan
              </p>
            </a>
          </li>

          <li class="nav-item" id='submenu'>
            <a href="../kinerja/data" class="nav-link">
              <i class="fa fa-timeline"></i>
              <p>
                Log
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <li class="nav-item pl-3">
                <a href="../record/aktifitas" class="nav-link">
                  <p>Aktifitas</p>
                </a>
              </li>
            </ul>
          </li> -->
          
      
          <li class="nav-header">Tools</li>

          <li class="nav-item">
              <a href="../aksi" class="nav-link">
                  <i class="nav-icon fas fa-user"></i>
                  <p>aksi</p>
              </a>
          </li>

          <li class="nav-item">
            <a href="../Pejabat" class="nav-link">
               <i class="fa fa-users"></i>
                <p>Pejabat</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="../video" class="nav-link">
                <i class="nav-icon fas fa-user"></i>
                <p>video</p>
            </a>
          </li>

          <!-- Tambahkan Menu Pulau di sini -->
          <li class="nav-item">
              <a href="../pulau" class="nav-link">
                  <i class="nav-icon fas fa-water"></i>
                  <p>Pulau</p>
              </a>
          </li>

          <li class="nav-item">
            <a href="../prestasi" class="nav-link">
                <i class="nav-icon fas fa-user"></i>
                <p>prestasi</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="../publikasi" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>
                Publikasi
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="../privilege" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>
                Privilege
              </p>
            </a>
          </li>

          <li class="nav-header">MENU</li>

          <li class="nav-item">
            <a href="../agenda" class="nav-link">
              <i class="nav-icon fa-solid fa-list-check"></i>
              <p>
                Agenda
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="../user/data" class="nav-link">
              <i class="nav-icon fa fa-picture-o" aria-hidden="true"></i>
              <p>
                Info Grafis
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <li class="nav-item pl-3">
                  <a href="../Infografis/survey-kepuasan-masyarakat" class="nav-link">
                    <p>Survey Kepuasan Masyarakat</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../Infografis" class="nav-link">
                    <p>Popup</p>
                  </a>
              </li>
            </ul>
          </li> 

          <li class="nav-item" id='submenu'>
            <a href="../kinerja/data" class="nav-link">
              <i class="nav-icon fa fa-tree" aria-hidden="true"></i>
              <p>
                Pariwisata
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <li class="nav-item pl-3">
                  <a href="../report/absen" class="nav-link">
                    <p>Kunjungan Wisatawan</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../panorama" class="nav-link">
                    <p>Panorama</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../report/absen" class="nav-link">
                    <p>Sejarah</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../report/absen" class="nav-link">
                    <p>Transportasi</p>
                  </a>
              </li>
            </ul>
          </li>

          <li class="nav-item" id='submenu'>
            <a href="../kinerja/data" class="nav-link">
              <i class="nav-icon fa fa-folder" aria-hidden="true"></i>
              <p>
                Publikasi
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <li class="nav-item pl-3">
                <a href="../berita" class="nav-link">
                  <p>Berita</p>
                </a>
              </li>
              <li class="nav-item pl-3">
                <a href="../album" class="nav-link">
                  <p>Berita Foto</p>
                </a>
              </li>
              <li class="nav-item pl-3">
                <a href="../user/data" class="nav-link">
                  <p>
                    PPID
                  </p>
                </a>
              </li>   
              
            </ul>
          </li>  

          <li class="nav-item" id='submenu'>
            <a href="../kinerja/data" class="nav-link">
              <i class="nav-icon fa fa-cogs" aria-hidden="true"></i>
              <p>
                Pengaturan
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <li class="nav-item pl-3">
                  <a href="../privilege" class="nav-link">
                    <p>Hak Akses</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../report/absen" class="nav-link">
                    <p>Kontak</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../kategori" class="nav-link">
                    <p>Kategori</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../prestasi" class="nav-link">
                    <p>Prestasi</p>
                  </a>
              </li>
              <li class="nav-item pl-3">
                  <a href="../report/absen" class="nav-link">
                    <p>Profile</p>
                  </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="../user" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>
                User
              </p>
            </a>
          </li>    

          <li class="nav-item">
            <a href="../destroy" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Log Out
              </p>
            </a>
          </li>    

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>