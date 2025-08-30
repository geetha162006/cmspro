<div class="span3">
  <div class="sidebar">
<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>

    <ul class="widget widget-menu unstyled">
      <li style="background:none !important; box-shadow:none !important;"><a href="javascript:history.back()" style="background:none !important; color:#000; box-shadow:none !important;"><i class="menu-icon icon-arrow-left"></i>Back</a></li>
    </ul>

    <ul class="widget widget-menu unstyled">
      
      <li class="<?php echo ($currentPage == 'dashboard.php' ? 'active' : ''); ?>"><a href="dashboard.php"><i class="menu-icon icon-dashboard"></i>Dashboard</a></li>
      <li class="<?php echo (in_array($currentPage, ['manager-notprocessed.php', 'manager-inprocess.php', 'manager-notforwarded.php', 'manager-closed.php']) ? 'open' : ''); ?>">
        <a data-toggle="collapse" href="#toggleManager">
          <i class="menu-icon icon-briefcase"></i>
          <i class="icon-chevron-down pull-right"></i>
          Manager
        </a>
        <ul id="toggleManager" class="collapse unstyled <?php echo (in_array($currentPage, ['manager-notprocessed.php', 'manager-inprocess.php', 'manager-notforwarded.php', 'manager-closed.php']) ? 'in' : ''); ?>">
          <li class="<?php echo ($currentPage == 'manager-notprocessed.php' ? 'active' : ''); ?>"><a href="manager-notprocessed.php"><i class="icon-tasks"></i>Not Process Yet Complaint</a></li>
          <li class="<?php echo ($currentPage == 'manager-inprocess.php' ? 'active' : ''); ?>"><a href="manager-inprocess.php"><i class="icon-spinner"></i>In Process Complaint</a></li>
          <li class="<?php echo ($currentPage == 'manager-notforwarded.php' ? 'active' : ''); ?>"><a href="manager-notforwarded.php"><i class="icon-mail-forward"></i>Not Forwarded Pending Complaints</a></li>
          <li class="<?php echo ($currentPage == 'manager-closed.php' ? 'active' : ''); ?>"><a href="manager-closed.php"><i class="icon-check"></i>Closed Complaints</a></li>
        </ul>
      </li>
    </ul>

    <ul class="widget widget-menu unstyled">
      <li class="<?php echo (in_array($currentPage, ['add-subadmin.php', 'manage-subadmins.php']) ? 'open' : ''); ?>">
        <a data-toggle="collapse" href="#togglePages1">
          <i class="menu-icon icon-group"></i>
          <i class="icon-chevron-down pull-right"></i><i class="icon-chevron-up pull-right"></i>
          Subordinates (Sub-admin)
        </a>
        <ul id="togglePages1" class="collapse unstyled <?php echo (in_array($currentPage, ['add-subadmin.php', 'manage-subadmins.php']) ? 'in' : ''); ?>">
          <li class="<?php echo ($currentPage == 'add-subadmin.php' ? 'active' : ''); ?>"><a href="add-subadmin.php"><i class="icon-user"></i>Add Subadmin</a></li>
          <li class="<?php echo ($currentPage == 'manage-subadmins.php' ? 'active' : ''); ?>"><a href="manage-subadmins.php"><i class="menu-icon icon-group"></i>Manage Subadmin</a></li>
        </ul>
      </li>
    </ul>

    <ul class="widget widget-menu unstyled">
      <li class="<?php echo (in_array($currentPage, ['notprocess-complaint.php', 'inprocess-complaint.php', 'notforwared-pending-complaints.php', 'closed-complaint.php', 'hold-complaint.php']) ? 'open' : ''); ?>">
        <a data-toggle="collapse" href="#togglePages">
          <i class="menu-icon icon-cog"></i>
          <i class="icon-chevron-down pull-right"></i><i class="icon-chevron-up pull-right"></i>
          Manage Complaint
        </a>
        <ul id="togglePages" class="collapse unstyled <?php echo (in_array($currentPage, ['notprocess-complaint.php', 'inprocess-complaint.php', 'notforwared-pending-complaints.php', 'closed-complaint.php', 'hold-complaint.php']) ? 'in' : ''); ?>">
          <li class="<?php echo ($currentPage == 'notprocess-complaint.php' ? 'active' : ''); ?>"><a href="notprocess-complaint.php"><i class="icon-tasks"></i>Not Process Yet Complaint</a></li>
          <li class="<?php echo ($currentPage == 'hold-complaint.php' ? 'active' : ''); ?>"><a href="hold-complaint.php"><i class="icon-pause"></i>Hold Complaints</a></li>
          <li class="<?php echo ($currentPage == 'inprocess-complaint.php' ? 'active' : ''); ?>"><a href="inprocess-complaint.php"><i class="icon-tasks"></i>In Process Complaint</a></li>
          <li class="<?php echo ($currentPage == 'notforwared-pending-complaints.php' ? 'active' : ''); ?>"><a href="notforwared-pending-complaints.php"><i class="icon-tasks"></i>Not Forwarded Pending Complaints</a></li>
          <li class="<?php echo ($currentPage == 'closed-complaint.php' ? 'active' : ''); ?>"><a href="closed-complaint.php"><i class="icon-tasks"></i>Closed Complaints</a></li>
        </ul>
      </li>
      <li class="<?php echo ($currentPage == 'manage-users.php' ? 'active' : ''); ?>"><a href="manage-users.php"><i class="menu-icon icon-group"></i>Manage users</a></li>
    </ul>

    <ul class="widget widget-menu unstyled">
      <li class="<?php echo (in_array($currentPage, ['bwdates-report-ds.php', 'subadmin-report-ds.php']) ? 'open' : ''); ?>">
        <a data-toggle="collapse" href="#togglePages122">
          <i class="menu-icon icon-paste"></i>
          <i class="icon-chevron-down pull-right"></i><i class="icon-chevron-up pull-right"></i>
          Reports
        </a>
        <ul id="togglePages122" class="collapse unstyled <?php echo (in_array($currentPage, ['bwdates-report-ds.php', 'subadmin-report-ds.php']) ? 'in' : ''); ?>">
          <li class="<?php echo ($currentPage == 'bwdates-report-ds.php' ? 'active' : ''); ?>"><a href="bwdates-report-ds.php"><i class="icon-file"></i>B/w Date Report</a></li>
          <li class="<?php echo ($currentPage == 'subadmin-report-ds.php' ? 'active' : ''); ?>"><a href="subadmin-report-ds.php"><i class="icon-file"></i>Sub Admin Report</a></li>
        </ul>
      </li>
    </ul>

    <ul class="widget widget-menu unstyled">
      <li class="<?php echo ($currentPage == 'category.php' ? 'active' : ''); ?>"><a href="category.php"><i class="menu-icon icon-tasks"></i>Add Category</a></li>
      <li class="<?php echo ($currentPage == 'subcategory.php' ? 'active' : ''); ?>"><a href="subcategory.php"><i class="menu-icon icon-tasks"></i>Add Sub-Category</a></li>
      <li class="<?php echo ($currentPage == 'state.php' ? 'active' : ''); ?>"><a href="state.php"><i class="menu-icon icon-paste"></i>Add State</a></li>
    </ul>

    <ul class="widget widget-menu unstyled">
      <li class="<?php echo ($currentPage == 'user-logs.php' ? 'active' : ''); ?>"><a href="user-logs.php"><i class="menu-icon icon-tasks"></i>User Login Log</a></li>
      <li><a href="logout.php"><i class="menu-icon icon-signout"></i>Logout</a></li>
    </ul>
  </div>
</div>