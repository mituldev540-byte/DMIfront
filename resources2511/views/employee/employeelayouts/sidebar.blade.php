@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    .sidebar-menu,
    .main-sidebar .user-panel,
    .sidebar-menu>li.header {
        white-space: nowrap;
        overflow: hidden;
    }

    .sidebar .nav .nav > li > a.active {
    background-color: #0e508f00;
    border-left-color: transparent;
}

.sidebar .nav .nav {
    background-color: #ddf5ff;
}

.skin-blue .sidebar-menu .treeview-menu>li.active>a {
    background-color: #075387;
}

    .sidebar-menu>li {
        border-bottom: 1px solid #fff;
        position: relative;
        margin: 0;
        padding: 0;
    }

    .sidebar-menu,
    .main-sidebar .user-panel,
    .sidebar-menu>li.header {
        white-space: nowrap;
        overflow: hidden;
    }

    .sidebar-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .skin-blue .sidebar-menu>li>a.active {
        background: #e0f3ff;
        color: #3f6ad8;
        font-weight: bold;
    }

    .skin-blue .sidebar-menu>li>a {
        border-left: 3px solid transparent;
        border-bottom: 1px solid #d5d5d5;
    }

    .sidebar-menu li>a {
        position: relative;
    }

    .sidebar-menu>li>a {
        padding: 0;
        display: block;
    }

    .fa-bak {
        background: #075387;
    }

    .fa-bak {
        padding: 15px 0;
        width: 48px !important;
        color: #fff;
        margin-right: 15px;
        text-align: center;
    }

    .skin-blue .sidebar-menu>li:hover>a,
    .skin-blue .sidebar-menu>li.active>a,
    .skin-blue .sidebar-menu>li.menu-open>a {
        background: #e0f3ff;
        color: #3f6ad8;
    }

    a {
        background-color: transparent;
    }

    #wrapper .sidebar {
        background-color: #fff !important;
    }

    body {
        background: #DDD;
        font-size: 16px;
        font-family: 'Lato', sans-serif !important;
        color: #444;
    }

    .sidebar-menu>li {
        border-bottom: 1px solid #fff;
        position: relative;
        margin: 0;
        padding: 0;
    }

    .skin-blue .sidebar-menu>li>a {
        border-left: 3px solid transparent;
        border-bottom: 1px solid #d5d5d5;
    }

    .skin-blue .sidebar a {
        color: #495057;
    }

    .sidebar .nav {
        margin: 0 0px 0 20px;
        background: #e0f3ff;
    }

    .sidebar .nav>li>a {
        color: #3f6ad8 !important;
    }

    .sidebar .nav>li>a:hover i,
    .sidebar .nav>li>a:focus i,
    .sidebar .nav>li>a.active i {
        color: #FFF;
    }

    .sidebar .nav>li>a:hover,
    .sidebar .nav>li>a:focus,
    .sidebar .nav>li>a.active {
        color: #FFF !important;
    }

    .sidebar .nav>li>a:hover {
        background: #075387 !important;
        color: #fff !important;
    }

    .icon-submenu {
        position: absolute;
        right: 15px;
        top: 50%;
        margin-top: -7px;
    }

    .slimScrollBar {
    background: rgba(255, 242, 179, 0) !important;
    opacity: 1 !important;
}
</style>

<?php
$segments = request()->segments();
$employeeID = Auth::user()->id ?? '';
$userrights = DB::table('employees')->where('id', $employeeID)->first();

?>
<div id="sidebar-nav" class="sidebar">
    <div class="sidebar-scroll skin-blue">
        <nav>
            <ul class="sidebar-menu tree">
                <li class="nav-sidebar"><a href="{{route('employee.employeedashboard')}}"><i class="fa-bak fa fa-home"></i><span>Dashboard</span></a></li>
                <li class="treeview {{ request()->is('employee/employeeprofile*') ? 'menu-open' : '' }}">
                    <a href="#Profile" data-toggle="collapse" class="{{ request()->is('employee/employeeprofile*') ? 'collapsed' : '' }}"><i class="fa fa-quote-left fa-bak"></i><span>Profile</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
                    <div id="Profile" class="collapse" style="{{ request()->is('employee/employeeprofile*') ? 'display:block;' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/employeeprofile*')  ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('employee/employeeprofile*') ? 'active' : '' }}"><a href="{{url('employee/employeeprofile')}}" class=""><i class="fa fa-genderless"></i>Profile</a></li>
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <li class=""><a href="#"><i class="fa fa-genderless"></i> Hiring</a></li>
                            <li class=""><a href="#"><i class="fa fa-genderless"></i> Application Rec'd</a></li>
                            <li class=""><a href="#"><i class="fa fa-genderless"></i> Candidate Data</a></li>
                            <li class=""><a href="#"><i class="fa fa-genderless"></i>EE / User -- Add / Edit</a></li>
                            <li class=""><a href="#"><i class="fa fa-genderless"></i>  Leave Application</a></li>
                            @else
                            <?php if($userrights->hiring_view_rights===1){?>
                            <li class=""><a href="#" ><i class="fa fa-genderless"></i> Hiring</a></li>
                            <?php } else { ?>
                            <li class=""><a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Hiring</a></li>
                            <?php } ?>
                            <?php if($userrights->application_Rec_view_rights===1){?>
                            <li class=""><a href="#"><i class="fa fa-genderless"></i> Application Rec'd</a></li>
                            <?php } else { ?>
                            <li class=""><a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Application Rec'd</a></li>
                            <?php } ?>
                            <?php if($userrights->Candidate_data_view_rights===1){?>
                            <li class=""><a href="#"><i class="fa fa-genderless"></i> Candidate Data</a></li>
                            <?php } else { ?>
                            <li class=""><a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Candidate Data</a></li>
                            <?php } ?>
                            <?php if($userrights->leave_application_view_rights===1){?>
                            <li class=""><a href="#"><i class="fa fa-genderless"></i>  Leave Application</a></li>
                            <?php } else { ?>
                            <li class=""><a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Leave Application</a></li>
                            <?php } ?>
                            @endif
                        </ul>
                    </div>
                </li>
                
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li><a href="{{url('/employee/insurancecompany')}}"><i class="fa fa-bak fa-building"></i><span>Insurance Company</span></a></li>
                @else
                <?php if($userrights->insurance_cmp_view_access===1){?>
                <li><a href="{{url('/employee/insurancecompany')}}"><i class="fa fa-bak fa-building"></i><span>Insurance Company</span></a></li>
                <?php } else { ?>
                <li><a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-bak fa-building"></i><span>Insurance Company</span></a></li>
                <?php } ?>
                @endif
              
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'menu-open active' : '' }}">
                    <a href="#Agent" data-toggle="collapse" class="{{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? '' : 'collapsed' }}">
                        <i class="fa fa-cogs fa-bak"></i>
                        <span>Agent / Agency</span>
                        <i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>

                    <div id="Agent" class="collapse {{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('employee/employeeagentinquiry*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/employeeagentinquiry') }}"><i class="fa fa-circle-o"></i>Agent / Agency -- Inquiry</a>
                            </li>
                            <li class="{{ request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empagentleadprospact') }}"><i class="fa fa-circle-o"></i>Agent -- Lead / Prospect</a>  
                            </li>
                            <li class="{{ request()->is('employee/empagent_agency_registration*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empagent_agency_registration') }}"><i class="fa fa-circle-o"></i> Agent / Agency Registration</a>
                            </li>
                            <li class="{{ request()->is('employee/empagent') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'active' : '' }}"> 
                                <a href="{{ url('/employee/empagent') }}"><i class="fa fa-circle-o"></i> Agent / Agency -- Add / Edit</a>
                            </li>
                        </ul>
                    </div>
                </li>
                @else
                <li class="treeview {{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'menu-open active' : '' }}">
                    <a href="#Agent" data-toggle="collapse" class="{{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? '' : 'collapsed' }}">
                        <i class="fa fa-cogs fa-bak"></i>
                        <span>Agent / Agency</span>
                        <i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>

                    <div id="Agent" class="collapse {{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/employeeagentinquiry*') || request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') || request()->is('employee/empagent_agency_registration*') || request()->is('employee/empagent*') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'display:block;' : '' }}">
                            <?php if($userrights->Inquiryviews===1){?>
                            <li class="{{ request()->is('employee/employeeagentinquiry*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/employeeagentinquiry') }}"><i class="fa fa-circle-o"></i>Agent / Agency -- Inquiry</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/employeeagentinquiry*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i>Agent / Agency -- Inquiry</a>
                            </li>
                            <?php } ?>
                            <?php if($userrights->taskviews==='1'){?>
                            <li class="{{ request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empagentleadprospact') }}"><i class="fa fa-circle-o"></i>Agent -- Lead / Prospect</a>  
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empagentleadprospact*') || request()->is('employee/empladd-agentLeadprospact*') || request()->is('employee/emplagentLeadprospactedit/*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i>Agent -- Lead / Prospect</a>  
                            </li>
                            <?php } ?>
                            <?php if($userrights->Registrationviews===1){?>
                            <li class="{{ request()->is('employee/empagent_agency_registration*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empagent_agency_registration') }}"><i class="fa fa-circle-o"></i> Agent / Agency Registration</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empagent_agency_registration*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i> Agent / Agency Registration</a>
                            </li>
                            <?php } ?>
                            <?php if($userrights->messageviews==='1'){?>
                            <li class="{{ request()->is('employee/empagent') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'active' : '' }}"> 
                                <a href="{{ url('/employee/empagent') }}"><i class="fa fa-circle-o"></i> Agent / Agency -- Add / Edit</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empagent') || request()->is('employee/emplAgentcreate*') || request()->is('employee/emplAgentedit/*') ? 'active' : '' }}"> 
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i> Agent / Agency -- Add / Edit</a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
                @endif
             
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'menu-open active' : '' }}">
                    <a href="#member" data-toggle="collapse" class="{{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? '' : 'collapsed' }}">
                        <i class="fa fa-cogs fa-bak"></i>
                        <span>Member</span>
                        <i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>

                    <div id="member" class="collapse {{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('employee/employeecustomerinquiry*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/employeecustomerinquiry') }}"><i class="fa fa-circle-o"></i> Mem -- Inquiry</a>
                            </li>
                            <li class="{{ request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/emplleadprospact') }}"><i class="fa fa-circle-o"></i> Mem -- Lead / Prospect</a>  
                            </li>
                            <li class="{{ request()->is('employee/employeemember_registration*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/employeemember_registration') }}"><i class="fa fa-circle-o"></i> Mem -- Registration</a>
                            </li>
                            <li class="{{ request()->is('employee/employeecustomer') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'active' : '' }}"> 
                                <a href="{{ url('/employee/employeecustomer') }}"><i class="fa fa-circle-o"></i> Mem -- Add / Edit</a>
                            </li>
                        </ul>
                    </div>
                </li>
                @else
                <li class="treeview {{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'menu-open active' : '' }}">
                    <a href="#member" data-toggle="collapse" class="{{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? '' : 'collapsed' }}">
                        <i class="fa fa-cogs fa-bak"></i>
                        <span>Member</span>
                        <i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>

                    <div id="member" class="collapse {{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/employeecustomerinquiry*') || request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') || request()->is('employee/employeemember_registration*') || request()->is('employee/employeecustomer*') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'display:block;' : '' }}">
                            <?php if($userrights->meminquiry_emp_rights_view===1){?>
                            <li class="{{ request()->is('employee/employeecustomerinquiry*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/employeecustomerinquiry') }}"><i class="fa fa-circle-o"></i> Mem -- Inquiry</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/employeecustomerinquiry*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i> Mem -- Inquiry</a>
                            </li>
                            <?php } ?>
                            <?php if($userrights->lead_views===1){?>
                            <li class="{{ request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/emplleadprospact') }}"><i class="fa fa-circle-o"></i> Mem -- Lead / Prospect</a>  
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/emplleadprospact*') || request()->is('employee/empladd-Leadprospact*') || request()->is('employee/empLeadprospactedit/*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i> Mem -- Lead / Prospect</a>  
                            </li>
                            <?php } ?>
                            <?php if($userrights->memRegistration_emp_rights_view===1){?>
                            <li class="{{ request()->is('employee/employeemember_registration*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/employeemember_registration') }}"><i class="fa fa-circle-o"></i> Mem -- Registration</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/employeemember_registration*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i> Mem -- Registration</a>
                            </li>
                            <?php } ?>
                            <?php if($userrights->client_emp_rights_view==='1'){?>
                            <li class="{{ request()->is('employee/employeecustomer') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'active' : '' }}"> 
                                <a href="{{ url('/employee/employeecustomer') }}"><i class="fa fa-circle-o"></i> Mem -- Add / Edit</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/employeecustomer') || request()->is('employee/emplcustomercreate*') || request()->is('employee/emplcustomeredit/*') ? 'active' : '' }}"> 
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i> Mem -- Add / Edit</a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
                @endif
                
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*')  ? 'menu-open' : '' }}">
                    <a href="#tasks" data-toggle="collapse" class="{{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? '' : 'collapsed' }}">
                        <i class="fa fa-quote-left fa-bak"></i>
                        <span>Task</span>
                        <i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>

                    <div id="tasks" class="collapse {{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? 'display:block;' : '' }}">
                            <!-- Task Add / Edit -->
                                <li class="{{ request()->is('employee/tasks*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/tasks') }}"><i class="fa fa-genderless"></i> Task -- Add / Edit</a>
                                </li>

                            <!-- Appointment -->
                                <li class="{{ request()->is('employee/appointments*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/appointments') }}"><i class="fa fa-genderless"></i> Appointment</a>
                                </li>

                            <!-- Message -->
                            <li class="treeview {{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? 'menu-open' : '' }}">
                                <a href="#message_menu" data-toggle="collapse" class="{{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? '' : 'collapsed' }}">
                                    <i class="fa fa-genderless"></i><span>Message</span>
                                    <i class="icon-submenu fa fa-angle-double-left"></i>
                                </a>
                                <div id="message_menu" class="collapse {{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? 'show' : '' }}">
                                    <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? 'display:block;' : '' }}">
                                        <li class="{{ request()->is('employee/messages*') ? 'active' : '' }}">
                                            <a href="{{ url('/employee/messages') }}"><i class="fa fa-genderless"></i> Message In</a>
                                        </li>
                                        <li class="{{ request()->is('employee/messageout*') ? 'active' : '' }}">
                                                <a href="{{ url('/employee/messageout') }}"><i class="fa fa-genderless"></i> Message Out</a>
                                            </li>
                                    </ul>
                                </div>
                            </li>
                            <!-- Leave Application -->
                            <li class="{{ request()->is('employee/leaveapp*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/leaveapp') }}"><i class="fa fa-genderless"></i> Leave Application</a>
                            </li>
                            <li class="{{ request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empupload') }}"><i class="fa fa-genderless"></i> Upload</a>
                            </li>
                        </ul>
                    </div>
                </li>
                @else
                <li class="treeview {{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*')  ? 'menu-open' : '' }}">
                    <a href="#tasks" data-toggle="collapse" class="{{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? '' : 'collapsed' }}">
                        <i class="fa fa-quote-left fa-bak"></i>
                        <span>Task</span>
                        <i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>

                    <div id="tasks" class="collapse {{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/tasks*') || request()->is('employee/appointments*') || request()->is('employee/messages*') || request()->is('employee/messageout*') || request()->is('employee/leaveapp*') || request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? 'display:block;' : '' }}">
                            <!-- Task Add / Edit -->
                                <?php if($userrights->emp_view_task_rights===1){?>
                                <li class="{{ request()->is('employee/tasks*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/tasks') }}"><i class="fa fa-genderless"></i> Task -- Add / Edit</a>
                                </li>
                                <?php } else { ?>
                                <li class="{{ request()->is('employee/tasks*') ? 'active' : '' }}">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Task -- Add / Edit</a>
                                </li>
                                <?php } ?>

                            <!-- Appointment -->
                                <?php if($userrights->appointmentviews==='1'){?>
                                <li class="{{ request()->is('employee/appointments*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/appointments') }}"><i class="fa fa-genderless"></i> Appointment</a>
                                </li>
                                <?php } else { ?>
                                <li class="{{ request()->is('employee/appointments*') ? 'active' : '' }}">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Appointment</a>
                                </li>
                                <?php } ?>
                            <!-- Message -->
                            <li class="treeview {{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? 'menu-open' : '' }}">
                                <a href="#message_menu" data-toggle="collapse" class="{{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? '' : 'collapsed' }}">
                                    <i class="fa fa-genderless"></i><span>Message</span>
                                    <i class="icon-submenu fa fa-angle-double-left"></i>
                                </a>
                                <div id="message_menu" class="collapse {{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? 'show' : '' }}">
                                    <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? 'display:block;' : '' }}">
                                        <?php if($userrights->emp_view_message_rights===1){?>
                                        <li class="{{ request()->is('employee/messages*') ? 'active' : '' }}">
                                            <a href="{{ url('/employee/messages') }}"><i class="fa fa-genderless"></i> Message In</a>
                                        </li>
                                        <li class="{{ request()->is('employee/messageout*') ? 'active' : '' }}">
                                            <a href="{{ url('/employee/messageout') }}"><i class="fa fa-genderless"></i> Message Out</a>
                                        </li>
                                        <?php } else { ?>
                                        <li class="{{ request()->is('employee/messages*') ? 'active' : '' }}">
                                            <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Message In</a>
                                        </li>
                                        <li class="{{ request()->is('employee/messageout*') ? 'active' : '' }}">
                                            <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Message Out</a>
                                        </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </li>

                            <!-- Leave Application -->
                            <?php if($userrights->leaveviews==='1'){?>
                            <li class="{{ request()->is('employee/leaveapp*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/leaveapp') }}"><i class="fa fa-genderless"></i> Leave Application</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/leaveapp*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Leave Application</a>
                            </li>
                            <?php } ?>

                            <?php if($userrights->updateaccess===1){?>
                            <li class="{{ request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empupload') }}"><i class="fa fa-genderless"></i> Upload</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empupload*') || request()->is('employee/empadminupload*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Upload</a>
                            </li>
                            <?php } ?>
                            

                        </ul>
                    </div>
                </li>
                @endif

                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('employee/empaccountcode*') || request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') || request()->is('employee/empgeneralledger*') || request()->is('employee/empreport*') ? 'menu-open' : '' }}">            
                <a href="#accountcode" data-toggle="collapse" class="{{ request()->is('employee/empaccountcode*') || request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') || request()->is('employee/empgeneralledger*') || request()->is('employee/empreport*') ? '' : 'collapsed' }}">
                    <i class="fa fa-inbox fa-bak"></i><span>Accounting</span>
                    <i class="icon-submenu fa fa-angle-double-left"></i>
                </a>
                <div id="accountcode" class="collapse {{ request()->is('employee/empaccountcode*') || request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') || request()->is('employee/empreport*') || request()->is('employee/empgeneralledger*') ? 'show' : '' }}">
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empaccountcode*') || request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') || request()->is('employee/empreport*') || request()->is('employee/empgeneralledger*') ? 'display:block;' : '' }}">
                             
                         <li class="treeview">
                                <a href="#AccountingTask" data-toggle="collapse" class="{{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? '' : 'collapsed' }}">
                                    <i class="fa fa-circle-o"></i><span>Accounting Task</span>
                                    <i class="icon-submenu fa fa-angle-double-left" style="margin: 0;"></i>
                                </a>
                                <div id="AccountingTask" class="collapse {{ request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') ? 'show' : '' }}">
                                 <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') ? 'display:block;' : '' }}">
                                    <li class="">
                                    <a href="#" class=""><i class="fa fa-circle-o"></i>  Payment</a>
                                    </li>
                                    <li class="">
                                        <a href="#" class=""><i class="fa fa-circle-o"></i> Receipt</a>
                                    </li>
                                    <li class="">
                                        <a href="#" class=""><i class="fa fa-circle-o"></i>Journal</a>
                                    </li>
                                 </ul>
                                </div>
                            </li>
                            
                           
                            <li class="{{ request()->is('employee/empgeneralledger*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empgeneralledger')}}" class=""><i class="fa fa-circle-o"></i> General Ledger</a>
                            </li>
                            <li class=" treeview {{ request()->is('employee/empreport*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empreport')}}" class=""><i class="fa fa-circle-o"></i> Report</a>
                                
                            </li>
                            <li class="{{ request()->is('employee/empaccountcode*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empaccountcode')}}" class=""><i class="fa fa-circle-o"></i>Accounting Code</a>
                            </li>
                        </ul>
                    </div>
			    </li>
                @else
                <li class="treeview {{ request()->is('employee/empaccountcode*') || request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') || request()->is('employee/empgeneralledger*') || request()->is('employee/empreport*') ? 'menu-open' : '' }}">            
                <a href="#accountcode" data-toggle="collapse" class="{{ request()->is('employee/empaccountcode*') || request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') || request()->is('employee/empgeneralledger*') || request()->is('employee/empreport*') ? '' : 'collapsed' }}">
                    <i class="fa fa-inbox fa-bak"></i><span>Accounting</span>
                    <i class="icon-submenu fa fa-angle-double-left"></i>
                </a>
                
                <div id="accountcode" class="collapse {{ request()->is('employee/empaccountcode*')  ? 'show' : '' }}">
                
                        <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empaccountcode*')  ? 'display:block;' : '' }}">
                             <li class="treeview">
                                <a href="#AccountingTask" data-toggle="collapse" class="{{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? '' : 'collapsed' }}">
                                    <i class="fa fa-circle-o"></i><span>Accounting Task</span>
                                    <i class="icon-submenu fa fa-angle-double-left"></i>
                                </a>
                                <div id="AccountingTask" class="collapse {{ request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') ? 'show' : '' }}">
                                 <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') ? 'display:block;' : '' }}">
                                   <?php if($userrights->payment_view_access===1){?>
                                    <li class="">
                                    <a href="#" class=""><i class="fa fa-circle-o"></i>  Payment</a>
                                    </li>
                                     <?php } else { ?>
                                      <li class="">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i>Payment</a>
                                    </li>
                                    <?php } ?>
                                    <?php if($userrights->receipt_view_access===1){?>
                                    <li class="">
                                        <a href="#" class=""><i class="fa fa-circle-o"></i> Receipt</a>
                                    </li>
                                     <?php } else { ?>
                                        <li class="">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i>Receipt</a>
                                        </li>
                                      <?php } ?>
                                     <?php if($userrights->receipt_view_access===1){?>
                                    <li class="">
                                        <a href="#" class=""><i class="fa fa-circle-o"></i>Journal</a>
                                    </li>
                                    <?php } else { ?>
                                        <li class="">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i>Journal</a>
                                        </li>
                                    <?php } ?>
                                 </ul>
                                </div>
                            </li>
                            <?php if($userrights->accountcode_view_access===1){?>
                            <li class="{{ request()->is('employee/empaccountcode*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empaccountcode')}}" class=""><i class="fa fa-circle-o"></i>Accounting Code</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empaccountcode*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i>Accounting Code</a>
                            </li>
                            <?php } ?>
                        </ul>
                        
                    </div>
			    </li>
                @endif

                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('/employee/employeequote*') || request()->is('/employee/employeepolicy*') ? 'menu-open' : '' }}">
                    <a href="#insurance_policy" data-toggle="collapse" class="{{ request()->is('employee/employeequote*') || request()->is('employee/employeepolicy*') ? 'collapsed' : '' }}">
                        <i class="fa fa-quote-left fa-bak"></i><span>Quote / Policy</span><i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>
                    
                    <div id="insurance_policy" class="collapse {{ request()->is('employee/employeequote*') || request()->is('employee/employeepolicy*') ? 'show' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/employeequote*') || request()->is('employee/employeepolicy*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('employee/employeequote*') ? 'active' : '' }}"><a href="{{url('/employee/employeequote')}}" class=""><i class="fa fa-circle-o"></i>Insurance Quote</a></li>
                            <li class="{{ request()->is('employee/employeepolicy*') ? 'active' : '' }}"><a href="{{url('/employee/employeepolicy')}}" class=""><i class="fa fa-circle-o"></i>Insurance Policy</a></li>
                        </ul>
                    </div>
                </li>
                @endif

                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="nav-sidebar"><a href="{{url('/employee/empadvertise')}}" class=""><i class="fa fa-inbox fa-bak"></i><span>Advertisement</span></a></li>
                @endif

                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('employee/empforms*') || request()->is('employee/empschedulesetup*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') || request()->is('employee/taxfederal*') || request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empTimelogout*') || request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'menu-open' : '' }}">
                    <a href="#empschedulesetup" data-toggle="collapse" class="{{ request()->is('employee/empforms*') || request()->is('employee/empschedulesetup*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') || request()->is('employee/taxfederal*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empsetup*') || request()->is('employee/empTimelogout*') ||request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/taxation*') || request()->is('employee/empstates*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'collapsed' : '' }}">
                        <i class="fa fa-inbox fa-bak"></i><span>Setup</span><i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>    
                    <div id="empschedulesetup" class="collapse {{ request()->is('employee/empforms*') || request()->is('employee/empschedulesetup*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') || request()->is('employee/taxfederal*') || request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empTimelogout*') || request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'show' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/empforms*') || request()->is('employee/emprnd*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') ||request()->is('employee/taxfederal*') || request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empTimelogout*') || request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'display:block;' : '' }}">
                            <li class="treeview {{ request()->is('employee/empwhoweare*') || request()->is('employee/empwhoweare/create*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empBendemailsetup/create*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">
                                    <i class="fa fa-circle-o"></i> <span>Home Page Setup</span>
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right" style="margin: 0;padding-top: 5px;"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empwhoweare*') || request()->is('employee/empwhoweare/create*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empBendemailsetup/create*') ? 'display:block;' : 'display:none;' }}">
                                  <li class="{{ request()->is('employee/empwhoweare*') || request()->is('employee/empwhoweare/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/empwhoweare') }}" class=""> <i class="fa fa-circle-o"></i><span>Who We Are</span></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="treeview {{ request()->is('employee/empholidays*') || request()->is('employee/empholidays/create*') || request()->is('employee/empbranch*') || request()->is('employee/empbranch/create*') || request()->is('employee/empposition*') || request()->is('employee/employeerules*') || request()->is('employee/empposition/create*') || request()->is('employee/emptermsagreement*') || request()->is('employee/emptermsagreement/create*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">
                                    <i class="fa fa-circle-o"></i> <span>Office Setup</span>
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right" style="margin-right: unset;"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empholidays*') || request()->is('employee/empholidays/create*') || request()->is('employee/empbranch*') || request()->is('employee/empbranch/create*') || request()->is('employee/empposition*') || request()->is('employee/employeerules*') || request()->is('employee/empposition/create*') || request()->is('employee/emptermsagreement*') || request()->is('employee/emptermsagreement/create*') ? 'display:block;' : 'display:none;' }}">
                                  <li class="{{ request()->is('employee/empholidays*') || request()->is('employee/empholidays/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/empholidays') }}" class=""> <i class="fa fa-circle-o"></i><span>Holidays</span></a>
                                    </li>

                                    <li class="{{ request()->is('employee/empbranch*') || request()->is('employee/empbranch/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/empbranch') }}" class=""> <i class="fa fa-circle-o"></i><span>Branch Setup</span></a>
                                    </li>

                                    <li class="{{ request()->is('employee/empposition*') || request()->is('employee/empposition/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/empposition') }}" class=""> <i class="fa fa-circle-o"></i><span>Position</span></a>
                                    </li>

                                    <li class="{{ request()->is('employee/employeerules*') || request()->is('employee/employeerules/create*') ? 'active' : '' }}">
                                        <a href="{{url('/employee/employeerules')}}" class=""><i class="fa fa-circle-o"></i><span> Rules / Responsibility </span></a>
                                    </li>

                                    <li class="{{ request()->is('employee/emptermsagreement*') || request()->is('employee/emptermsagreement/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/emptermsagreement') }}" class=""> <i class="fa fa-circle-o"></i><span>Terms & Cond / Agreement</span></a>
                                    </li>

                                    <li class="{{ request()->is('employee/emailaccess*') ? 'active' : '' }}"><a href="{{url('/employee/emailaccess')}}" class=""><i class="fa fa-circle-o"></i> Email / Telephone Setup</a></li>

                                </ul>
                            </li>
                            
                            <li class="treeview {{ request()->is('employee/taxfederal*') || request()->is('employee/taxfederal/create*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/taxfederal/create*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptaxstate*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">
                                    <i class="fa fa-circle-o"></i> <span>Type Of Authority</span>
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right" style="margin-right: unset;"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/taxfederal*') || request()->is('employee/taxfederal/create*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptaxstate*') ? 'display:block;' : 'display:none;' }}">
                                  <li class="{{ request()->is('employee/taxfederal*') || request()->is('employee/taxfederal/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/taxfederal') }}" class=""> <i class="fa fa-circle-o"></i><span>Federal</span></a>
                                  </li>
                                  <li class="{{ request()->is('employee/empstates*') || request()->is('employee/taxation*') ? 'active' : '' }}">
                                        <a href="{{ url('/employee/empstates') }}" class=""><i class="fa fa-circle-o"></i><span>State</span></a>
                                  </li>

                                  <li class="{{ request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptaxstate*') ? 'active' : '' }}" class=""><a href="{{url('/employee/empcountry')}}" class=""><i class="fa fa-circle-o"></i><span> Country / State / County</span></a></li>
                                </ul>
                            </li> 
                           

                            <li class="{{ request()->is('employee/empproduct*') ? 'active' : '' }}"><a href="{{url('/employee/empproduct')}}" class=""><i class="fa fa-circle-o"></i><span>Product</span></a></li>
                            
                            <li>
                                <a href="javascript:void(0);" class="authority-toggle"><i class="fa fa-circle-o"></i><span>Pricing</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right" style="margin-right: unset;"></i>
                                </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="">
                                    <li class=""><a href="{{url('/employee/emppricingCommercial')}}" class=""><i class="fa fa-circle-o"></i>Commercial</a></li>
                                    <li class=""><a href="{{url('/employee/emppersonalmembership')}}" class=""><i class="fa fa-circle-o"></i>Personal</a></li> 
                                    <li class=""><a href="{{url('/employee/empbothcomandper')}}" class=""><i class="fa fa-circle-o"></i>Both (Com & Per)</a></li> 
                                </ul>
                            </li>
                            <li class="{{ request()->is('employee/empresidentialLendor*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empresidentialLendor') }}" class="">
                                    <i class="fa fa-circle-o"></i><span>Bank / Vendor / Other</span>
                                </a>
                            </li>
                            <li class="{{ request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ? 'active' : '' }}"><a href="{{url('/employee/empsetup')}}" class=""><i class="fa fa-circle-o"></i><span>Login Form Setup</span></a></li>
                            <li class="{{ request()->is('employee/empappointment_worktype*') ? 'active' : '' }}"><a href="{{url('/employee/empappointment_worktype')}}" class=""><i class="fa fa-circle-o"></i><span>Appointment Work Type</span></a></li>
                            <li class="{{ request()->is('employee/emprating*') ? 'active' : '' }}"><a href="{{url('/employee/emprating')}}" class=""><i class="fa fa-circle-o"></i><span>Rating Companies</span></a></li>

                            <li class="{{ request()->is('employee/empforms*') ? 'active' : '' }}"><a href="{{url('/employee/empforms')}}" class=""><i class="fa fa-circle-o"></i><span>Agreement / Form / Ltr</span></a></li>

                            <li class="{{ request()->is('employee/empschedulesetup*') ? 'active' : '' }}"><a href="{{url('/employee/empschedulesetup')}}" class=""><i class="fa fa-circle-o"></i><span>Schedule</span></a></li>

                            <li class="{{ request()->is('employee/empservicetype*') ? 'active' : '' }}"><a href="{{url('/employee/empservicetype')}}" class=""><i class="fa fa-circle-o"></i><span>Type Of Service</span></a></li>
                        
                            <li class="treeview {{ request()->is('employee/empTimelogout*') || request()->is('employee/empTimelogout/create*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empBendemailsetup/create*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">
                                    <i class="fa fa-circle-o"></i> <span>Admin Only</span>
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empTimelogout*') || request()->is('employee/empTimelogout/create*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empBendemailsetup/create*') ? 'display:block;' : 'display:none;' }}">
                                  <li class="{{ request()->is('employee/empTimelogout*') || request()->is('employee/empTimelogout/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/empTimelogout') }}" class=""> <i class="fa fa-circle-o"></i><span>Timer Log Out</span></a>
                                    </li>
                                    
                                    <li class="{{ request()->is('employee/empBendemailsetup*') || request()->is('employee/empBendemailsetup*') ? 'active' : '' }}">
                                        <a href="{{ url('/employee/empBendemailsetup') }}" class=""><i class="fa fa-circle-o"></i><span>Bend Email Setup</span></a>
                                    </li>
                                
                                </ul>
                            </li>
                            
                            <li class="treeview {{ request()->is('employee/empwccode*') || request()->is('employee/empwccode/create*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">
                                    <i class="fa fa-circle-o"></i> <span>Other</span>
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empwccode*') || request()->is('employee/empwccode/create*') ? 'display:block;' : 'display:none;' }}">
                                  <li class="{{ request()->is('employee/empwccode*') || request()->is('employee/empwccode/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/empwccode') }}" class=""> <i class="fa fa-circle-o"></i><span>Wc Code</span></a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </li>
                @else
                <li class="treeview {{ request()->is('employee/empforms*') || request()->is('employee/empschedulesetup*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') || request()->is('employee/taxfederal*') || request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empTimelogout*') || request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'menu-open' : '' }}">
                    <a href="#empschedulesetup" data-toggle="collapse" class="{{ request()->is('employee/empforms*') || request()->is('employee/empschedulesetup*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') || request()->is('employee/taxfederal*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empsetup*') || request()->is('employee/empTimelogout*') ||request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/taxation*') || request()->is('employee/empstates*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'collapsed' : '' }}">
                        <i class="fa fa-inbox fa-bak"></i><span>Setup</span><i class="icon-submenu fa fa-angle-double-left"></i>
                    </a>    
                    <div id="empschedulesetup" class="collapse {{ request()->is('employee/empforms*') || request()->is('employee/empschedulesetup*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') || request()->is('employee/taxfederal*') || request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empTimelogout*') || request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'show' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/empforms*') || request()->is('employee/emprnd*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') ||request()->is('employee/taxfederal*') || request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empTimelogout*') || request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'display:block;' : '' }}">
                            <li class="treeview {{ request()->is('employee/empholidays*') || request()->is('employee/empholidays/create*') || request()->is('employee/empbranch*') || request()->is('employee/empbranch/create*') || request()->is('employee/empposition*') || request()->is('employee/employeerules*') || request()->is('employee/empposition/create*') || request()->is('employee/emptermsagreement*') || request()->is('employee/emptermsagreement/create*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">
                                    <i class="fa fa-circle-o"></i> <span>Office Setup</span>
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right" style="margin-right: unset;"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empholidays*') || request()->is('employee/empholidays/create*') || request()->is('employee/empbranch*') || request()->is('employee/empbranch/create*') || request()->is('employee/empposition*') || request()->is('employee/employeerules*') || request()->is('employee/empposition/create*') || request()->is('employee/emptermsagreement*') || request()->is('employee/emptermsagreement/create*') ? 'display:block;' : 'display:none;' }}">
                                    <?php if($userrights->emp_view_rules_rights===1){?>
                                    <li class="{{ request()->is('employee/employeerules*') || request()->is('employee/employeerules/create*') ? 'active' : '' }}">
                                        <a href="{{url('/employee/employeerules')}}" class=""><i class="fa fa-circle-o"></i><span> Rules / Responsibility </span></a>
                                    </li>
                                    <?php } else { ?>
                                    <li class="{{ request()->is('employee/employeerules*') || request()->is('employee/employeerules/create*') ? 'active' : '' }}">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span> Rules / Responsibility </span></a>
                                    </li>
                                    <?php } ?>
                                    <?php if($userrights->email_access===1){?>
                                    <li class="{{ request()->is('employee/emailaccess*') ? 'active' : '' }}">
                                        <a href="{{url('/employee/emailaccess')}}" class=""><i class="fa fa-circle-o"></i> Email / Telephone Setup</a>
                                    </li>
                                    <?php } else { ?>
                                    <li class="{{ request()->is('employee/emailaccess*') ? 'active' : '' }}">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i> Email / Telephone Setup</a>
                                    </li>
                                    <?php } ?>
                                </ul>
                            </li>
                            
                            <li class="treeview {{ request()->is('employee/taxfederal*') || request()->is('employee/taxfederal/create*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/taxfederal/create*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptaxstate*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">
                                    <i class="fa fa-circle-o"></i> <span>Type Of Authority</span>
                                    <span class="pull-right-container">
                                        <i class="fa fa-angle-left pull-right"  style="margin-right: unset;"></i>
                                    </span>
                                </a>
                                <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/taxfederal*') || request()->is('employee/taxfederal/create*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptaxstate*') ? 'display:block;' : 'display:none;' }}">
                                  <?php if($userrights->emp_view_federal_rights==='1'){?>
                                  <li class="{{ request()->is('employee/taxfederal*') || request()->is('employee/taxfederal/create*')? 'active' : '' }}">
                                        <a href="{{ url('/employee/taxfederal') }}" class=""> <i class="fa fa-circle-o"></i><span>Federal</span></a>
                                  </li>
                                  <?php } else { ?>
                                 <li class="{{ request()->is('employee/taxfederal*') || request()->is('employee/taxfederal/create*')? 'active' : '' }}">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"> <i class="fa fa-circle-o"></i><span>Federal</span></a>
                                  </li>
                                  <?php } ?>
                                  <?php if($userrights->emp_view_state_rights==='1'){?>
                                  <li class="{{ request()->is('employee/empstates*') || request()->is('employee/taxation*') ? 'active' : '' }}">
                                        <a href="{{ url('/employee/empstates') }}" class=""><i class="fa fa-circle-o"></i><span>State</span></a>
                                  </li>
                                  <?php } else { ?>
                                   <li class="{{ request()->is('employee/empstates*') || request()->is('employee/taxation*') ? 'active' : '' }}">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span>State</span></a>
                                   </li>
                                  <?php } ?>
                                  <?php if($userrights->emp_view_county_rights===1){?>
                                  <li class="{{ request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptaxstate*') ? 'active' : '' }}" class="">
                                    <a href="{{url('/employee/empcountry')}}" class=""><i class="fa fa-circle-o"></i><span> Country / State / County</span></a>
                                  </li>
                                  <?php } else { ?>
                                  <li class="{{ request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptaxstate*') ? 'active' : '' }}" class="">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span> Country / State / County</span></a>
                                  </li>
                                  <?php } ?>
                                </ul>
                            </li> 
                           
                            <?php if($userrights->emp_view_product_rights===1){?>
                            <li class="{{ request()->is('employee/empproduct*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empproduct')}}" class=""><i class="fa fa-circle-o"></i><span>Product</span></a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empproduct*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span>Product</span></a>
                            </li>
                            <?php } ?>

                            <?php if($userrights->emp_view_bank_rights===1 || $userrights->emp_view_vendor_rights===1){?>
                            <li class="{{ request()->is('employee/empresidentialLendor*') ? 'active' : '' }}">
                                <a href="{{ url('/employee/empresidentialLendor') }}" class=""><i class="fa fa-circle-o"></i><span> Bank / Vendor / Other </span></a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empresidentialLendor*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span> Bank / Vendor / Other </span></a>
                            </li>
                            <?php } ?>

                            <?php if($userrights->emp_view_form_rights===1){?>
                            <li class="{{ request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empsetup')}}" class=""><i class="fa fa-circle-o"></i><span>Login Form Setup</span></a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ? 'active' : '' }}">
                                <a  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span>Login Form Setup</span></a>
                            </li>
                            <?php } ?>

                            <?php if($userrights->insurance_Agreement_tab===1){?>
                            <li class="{{ request()->is('employee/empforms*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empforms')}}" class=""><i class="fa fa-circle-o"></i><span>Agreement / Form / Ltr</span></a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empforms*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span>Agreement / Form / Ltr</span></a>
                            </li>
                            <?php } ?>

                            <?php if($userrights->emp_view_schedule_rights===1){?>
                            <li class="{{ request()->is('employee/empschedulesetup*') ? 'active' : '' }}">
                                <a href="{{url('/employee/empschedulesetup')}}" class=""><i class="fa fa-circle-o"></i><span>Schedule</span></a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/empschedulesetup*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-circle-o"></i><span>Schedule</span></a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
                @endif
                
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview" >
                <a href="#report"  data-toggle="collapse">
                        <i class="fa fa-inbox fa-bak"></i> <span>Report</span>
                       

                    <span class="pull-right-container">
                       <i class="icon-submenu fa fa-angle-double-left"></i>
                    </span>
                    </a>
                     <div id="report" class="collapse {{ request()->is('employee/empaccountcode*')  ? 'show' : '' }}">
                             <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/empforms*') || request()->is('employee/emprnd*') || request()->is('employee/empproduct*') || request()->is('employee/employeerules*') ||request()->is('employee/taxfederal*') || request()->is('employee/empsetup*') || request()->is('employee/empadmin*') || request()->is('employee/empbroker*') || request()->is('employee/customer-empsetup*') || request()->is('employee/employee-empsetup*') || request()->is('employee/empagencyagent*') ||  request()->is('employee/empappointment_worktype*') || request()->is('employee/emprating*') || request()->is('employee/empservicetype*') || request()->is('employee/empTimelogout*') || request()->is('employee/empwccode*') || request()->is('employee/empwhoweare*') || request()->is('employee/empholidays*') || request()->is('employee/empbranch*') || request()->is('employee/empposition*') || request()->is('employee/emptermsagreement*') || request()->is('employee/empBendemailsetup*') || request()->is('employee/empstates*') || request()->is('employee/taxation*') || request()->is('employee/empcountry*') || request()->is('employee/emptaxstate/create*') || request()->is('employee/empstate/create*') || request()->is('employee/empstate/*') || request()->is('employee/emptaxstate*') || request()->is('employee/emptaxstate/*') || request()->is('employee/emptempcomplaint/*') || request()->is('employee/emptempcontact/*') ? 'display:block;' : '' }}">
                            <li class="treeview {{ request()->is('employee/empholidays*') || request()->is('employee/empholidays/create*') || request()->is('employee/empbranch*') || request()->is('employee/empbranch/create*') || request()->is('employee/empposition*') || request()->is('employee/employeerules*') || request()->is('employee/empposition/create*') || request()->is('employee/emptermsagreement*') || request()->is('employee/emptermsagreement/create*') ? 'menu-open' : '' }}">
                                <a href="javascript:void(0);" class="authority-toggle">    
                            <a href="#history" data-toggle="collapse" class="{{ request()->is('employee/messages*') || request()->is('employee/messageout*') ? '' : 'collapsed' }}">
                                    <i class="fa fa-circle-o"></i><span>History</span>
                                    
                                    <i class="icon-submenu fa fa-angle-double-left" style="margin: 0;"></i>
                                    
                                </a>
                                <div id="history" class="collapse {{ request()->is('employee/empinsurancehistory*') || request()->is('employee/emphistoryagents*') || request()->is('employee/empmemberhistory*') ? 'show' : '' }}">
                                 <ul class="treeview-menu nav sub_nav" >
                                    <li class="">
                                    <a href="{{url('/employee/empinsurancehistory')}}" class=""><i class="fa fa-circle-o"></i> Insurance Company History </a>
                                    </li>
                                    <li class="{{ request()->is('employee/emphistoryagents*') ? 'active' : '' }}">
                                        <a href="{{url('/employee/emphistoryagents')}}" class=""><i class="fa fa-circle-o"></i> Agent History</a>
                                    </li>
                                    <li class="{{ request()->is('employee/empmemberhistory*') ? 'active' : '' }}">
                                        <a href="{{url('/employee/empmemberhistory')}}" class=""><i class="fa fa-circle-o"></i> Member History</a>
                                    </li>
                                 </ul>
                                </div>
                                 </li>
                            </ul>
                                </div>
                           
                </li> 
              
                <li><a href="#"><i class="fa fa-user fa-bak"></i><span>Database</span></a></li>  
                @endif
               
               @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('employee/empReferance*') || request()->is('employee/emprnd*') ? 'menu-open' : '' }}">
                    <a href="#howtodos" data-toggle="collapse" class="{{ request()->is('employee/empReferance*') || request()->is('employee/emprnd*') ? 'collapsed' : '' }}"><i class="fa fa-quote-left fa-bak"></i><span>Info</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
                    <div id="howtodos" class="collapse" style="{{ request()->is('employee/howtodos*') || request()->is('employee/emailaccess*') ? 'display:block;' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/empReferance*') || request()->is('employee/emprnd*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('employee/howtodos*') ? 'active' : '' }}">
                                <a href="{{url('/employee/howtodos')}}" class=""><i class="fa fa-genderless"></i>How - To - Do</a>
                            </li>
                        </ul>
                    </div>
                </li>
                @else
                <li class="treeview {{ request()->is('employee/howtodos*') ? 'menu-open' : '' }}">
                    <a href="#howtodos" data-toggle="collapse" class="{{ request()->is('employee/howtodos*')  ? 'collapsed' : '' }}"><i class="fa fa-quote-left fa-bak"></i><span>Info</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
                    <div id="howtodos" class="collapse" style="{{ request()->is('employee/howtodos*') ? 'display:block;' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/howtodos*') ? 'display:block;' : '' }}">
                            <?php if($userrights->emp_view_access_howtodo===1){?>
                            <li class="{{ request()->is('employee/howtodos*') ? 'active' : '' }}">
                                <a href="{{url('/employee/howtodos')}}" class=""><i class="fa fa-genderless"></i>How - To - Do</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/howtodos*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i>How - To - Do</a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
                @endif
    
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <li class="treeview {{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'menu-open' : '' }}">
                    <a href="#support" data-toggle="collapse" class="{{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'collapsed' : '' }}"><i class="fa fa-quote-left fa-bak"></i><span>Inquiry / Support</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
                    <div id="support" class="collapse" style="{{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'display:block;' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'display:block;' : '' }}">
                            <li class="{{ request()->is('employee/empcomplaint*') ? 'active' : '' }}"><a href="{{url('/employee/empcomplaint')}}" class=""><i class="fa fa-genderless"></i>Complaint</a></li>
                            <li class="{{ request()->is('employee/contacts*') ? 'active' : '' }}"><a href="{{url('/employee/contacts')}}" class=""><i class="fa fa-genderless"></i>Contact Us</a></li>
                            <li><a href="#" class=""><i class="fa fa-genderless"></i>Support</a></li>
                        </ul>
                    </div>
                </li>
                @else
                <li class="treeview {{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'menu-open' : '' }}">
                    <a href="#support" data-toggle="collapse" class="{{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'collapsed' : '' }}"><i class="fa fa-quote-left fa-bak"></i><span>Inquiry / Support</span><i class="icon-submenu fa fa-angle-double-left"></i></a>
                    <div id="support" class="collapse" style="{{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'display:block;' : '' }}">
                        <ul class=" treeview-menu nav sub_nav" style="{{ request()->is('employee/empcomplaint*') || request()->is('employee/contacts*') ? 'display:block;' : '' }}">
                            <?php if($userrights->insurance_Contact_tab===1){?>
                            <li class="{{ request()->is('employee/contacts*') ? 'active' : '' }}">
                                <a href="{{url('/employee/contacts')}}" class=""><i class="fa fa-genderless"></i>Contact Us</a>
                            </li>
                            <?php } else { ?>
                            <li class="{{ request()->is('employee/contacts*') ? 'active' : '' }}">
                                <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i>Contact Us</a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
                @endif

                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                    <li class="treeview {{ request()->is('employee/empReferance*') || request()->is('employee/empReferance/create*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') || request()->is('employee/emptempcontact*') || request()->is('employee/emptempcomplaint*') ? 'menu-open' : '' }}">
                        <a href="#other" data-toggle="collapse" class="{{ request()->is('employee/empReferance*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') || request()->is('employee/emptempcontact*') || request()->is('employee/emptempcomplaint*') ? 'collapsed' : '' }}">
                            <i class="fa fa-quote-left fa-bak"></i>
                            <span>Other</span>
                            <i class="icon-submenu fa fa-angle-double-left"></i>
                        </a>
                        <div id="other" class="collapse {{ request()->is('employee/empReferance*') || request()->is('employee/empReferance/create*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') ? 'show' : '' }}">
                            <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empReferance*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') ? 'display:block;' : '' }}">
                                <li class="{{ request()->is('employee/empReferance*') || request()->is('employee/empReferance/create*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/empReferance') }}" class=""><i class="fa fa-genderless"></i> Reference</a>
                                </li>
                                <li class="{{ request()->is('employee/emprnd*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/emprnd') }}" class=""><i class="fa fa-genderless"></i> R & D</a>
                                </li>
                                <li class="{{ request()->is('employee/emphomepagedate*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/emphomepagedate') }}" class=""><i class="fa fa-genderless"></i> Home Page Date</a>
                                </li>
                                <li class="{{ request()->is('employee/empcronjob*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/empcronjob') }}" class=""><i class="fa fa-genderless"></i> Cronjob</a>
                                </li>
                                <li class="{{ request()->is('employee/empbackup*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/empbackup') }}" class=""><i class="fa fa-genderless"></i> Backup</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @else
                    <li class="treeview {{ request()->is('employee/empReferance*') || request()->is('employee/empReferance/create*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') || request()->is('employee/emptempcontact*') || request()->is('employee/emptempcomplaint*') ? 'menu-open' : '' }}">
                        <a href="#other" data-toggle="collapse" class="{{ request()->is('employee/empReferance*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') || request()->is('employee/emptempcontact*') || request()->is('employee/emptempcomplaint*') ? 'collapsed' : '' }}">
                            <i class="fa fa-quote-left fa-bak"></i>
                            <span>Other</span>
                            <i class="icon-submenu fa fa-angle-double-left"></i>
                        </a>
                        <div id="other" class="collapse {{ request()->is('employee/empReferance*') || request()->is('employee/empReferance/create*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') ? 'show' : '' }}">
                            <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/empReferance*') || request()->is('employee/emprnd*') || request()->is('employee/emphomepagedate*') || request()->is('employee/empcronjob*') || request()->is('employee/empbackup*') ? 'display:block;' : '' }}">
                                <?php if($userrights->emp_view_reference_rights===1){?>
                                <li class="{{ request()->is('employee/empReferance*') || request()->is('employee/empReferance/create*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/empReferance') }}" class=""><i class="fa fa-genderless"></i> Reference</a>
                                </li>
                                <?php } else { ?>
                                <li class="{{ request()->is('employee/empReferance*') || request()->is('employee/empReferance/create*') ? 'active' : '' }}">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Reference</a>
                                </li>
                                <?php } ?>
                                <?php if($userrights->emp_view_rnd_rights===1){?>
                                <li class="{{ request()->is('employee/emprnd*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/emprnd') }}" class=""><i class="fa fa-genderless"></i> R & D</a>
                                </li>
                                <?php } else { ?>
                                <li class="{{ request()->is('employee/emprnd*') ? 'active' : '' }}">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> R & D</a>
                                </li>
                                <?php } ?>
                                <?php if($userrights->emp_view_cronjob_rights===1){?>
                                <li class="{{ request()->is('employee/empcronjob*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/empcronjob') }}" class=""><i class="fa fa-genderless"></i> Cronjob</a>
                                </li>
                                <?php } else { ?>
                                <li class="{{ request()->is('employee/empcronjob*') ? 'active' : '' }}">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Cronjob</a>
                                </li>
                                <?php } ?>
                                <?php if($userrights->emp_view_backup_rights===1){?>
                                <li class="{{ request()->is('employee/empbackup*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/empbackup') }}" class=""><i class="fa fa-genderless"></i> Backup</a>
                                </li>
                                <?php } else { ?>
                                <li class="{{ request()->is('employee/empbackup*') ? 'active' : '' }}">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Backup</a>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </li>
                    @endif

                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights == '1')
                    <li class="treeview {{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'menu-open' : '' }}">
                        <a href="#tempdata" data-toggle="collapse" class="{{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'collapsed' : '' }}">
                            <i class="fa fa-quote-left fa-bak"></i>
                            <span> Temp Data </span>
                            <i class="icon-submenu fa fa-angle-double-left"></i>
                        </a>
                        <div id="tempdata" class="collapse {{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'show' : '' }}">
                            <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'display:block;' : '' }}">
                                <li class="{{ request()->is('employee/emptempcomplaint*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/emptempcomplaint') }}" class=""><i class="fa fa-genderless"></i>Complaint</a>
                                </li>
                                <li class="{{ request()->is('employee/emptempcontact*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/emptempcontact') }}" class=""><i class="fa fa-genderless"></i> Contact</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @else
                    <li class="treeview {{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'menu-open' : '' }}">
                        <a href="#tempdata" data-toggle="collapse" class="{{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'collapsed' : '' }}">
                            <i class="fa fa-quote-left fa-bak"></i>
                            <span> Temp Data </span>
                            <i class="icon-submenu fa fa-angle-double-left"></i>
                        </a>
                        <div id="tempdata" class="collapse {{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'show' : '' }}">
                            <ul class="treeview-menu nav sub_nav" style="{{ request()->is('employee/emptempcomplaint*') || request()->is('employee/emptempcontact*') ? 'display:block;' : '' }}">
                                <?php if($userrights->insurance_Contact_tab===1){?>
                                <li class="{{ request()->is('employee/emptempcontact*') ? 'active' : '' }}">
                                    <a href="{{ url('/employee/emptempcontact') }}" class=""><i class="fa fa-genderless"></i> Contact</a>
                                </li>
                                <?php } else { ?>
                                <li class="{{ request()->is('employee/emptempcontact*') ? 'active' : '' }}">
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-genderless"></i> Contact</a>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </li>
                    @endif

                <li><a href="{{ route('employee.logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="fa-bak fa fa-sign-out"></i><span>Logout</span></a></li>
                
                <form id="logout-form" action="{{ route('employee.logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
            </ul>
        </nav>
    </div>
</div>
<script>
    var selector = '.nav li';

    /*$(selector).on('click', function(){
     $(selector).removeClass('active');
     $(this).addClass('active');
     });*/
    // for sidebar menu entirely but not cover treeview
    var url = window.location;
    $('ul.sidebar-menu a').filter(function() {
        return this.href == url;
    }).addClass('active');
</script>

@php
    $timer = DB::table('Timer_Log_out')->where('type', 'Employee')->value('time'); 
    list($h,$m) = explode(":", $timer);
    $totalMilliseconds = (($h*3600)+($m*60))*1000;
@endphp

<!-- HTML modal + countdown -->
<div class="modal fade" id="newmyModals" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="margin-left: 243px;">Session Timeout Warning</h5>
        <button type="button" class="close" data-dismiss="modal" style="margin-left: auto;">&times;</button>
      </div>
      <div class="modal-body text-center">
        <div id="countdownDisplay" style="display:none; background-color:rgba(255,0,0,0.7); color:white; padding:10px; font-size:16px; border-radius:4px;">
          Your session will expire in <span id="countdownTimer">05:00</span>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
				
                    You do not have acces to this function
				</p>
			</div>
		</div>
	</div>
</div>
<script>
  var idleTime       = <?= $totalMilliseconds ?>;
  var sessionStart   = Date.now();
  var sessionEndDate = new Date(sessionStart + idleTime);

  $(function(){
    var countdownStarted = false,
        idleTimer;

    function resetIdleTimer(){
      clearTimeout(idleTimer);

      // how many ms until session end?
      var msToEnd = sessionEndDate.getTime() - Date.now();
      if (msToEnd < 0) msToEnd = 0;

      // schedule logout exactly at sessionEndDate
      idleTimer = setTimeout(function(){
        window.location.href = "{{ route('employees.logout') }}";
      }, msToEnd);

      // schedule countdown 5 minutes before end
      var msToWarning = msToEnd - 5*60*1000;
      if (msToWarning > 0 && !countdownStarted){
        setTimeout(startCountdown, msToWarning);
        countdownStarted = true;
      }
    }

    function startCountdown(){
      // show modal
      $('#newmyModals').modal('show');

      // show countdown box
      $('#countdownDisplay').show();

      var timeLeft = 5*60; // seconds
      var timerSpan = $('#countdownTimer');

      countdownTimer = setInterval(function(){
        var mm = Math.floor(timeLeft/60),
            ss = timeLeft % 60;
        if (ss<10) ss = '0'+ss;
        timerSpan.text(mm+':'+ss);

        if (timeLeft-- <= 0){
          clearInterval(countdownTimer);
        }
      }, 1000);
    }

    // reset on any activity
    $(document).on('mousemove keydown scroll', resetIdleTimer);

    // start first cycle
    resetIdleTimer();
  });
</script>


 {{-- <script>
    // Set the initial time in seconds
    let timeInSeconds = {{ $sessionLifetime }}; // 10 minutes

    // Update the timer display
    function updateTimer() {
      const minutes = Math.floor(timeInSeconds / 60);
      const seconds = timeInSeconds % 60;

      const formattedTime = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
      document.getElementById('timer').innerText = formattedTime;

      // Check if the timer has reached 0
      if (timeInSeconds === 0) {
        clearInterval(timerInterval);
       // alert('Timer expired!');
      } else {
        timeInSeconds--;
      }
    }

    // Call updateTimer every second (1000 milliseconds)
    const timerInterval = setInterval(updateTimer, 1000);

    // Stop the timer after 9 minutes (540 seconds)
    setTimeout(() => {
      clearInterval(timerInterval);
      document.getElementById('timer').innerText = '00:00';
    }, 540000);
  </script>  --}}

<script>
$(document).ready(function(){
    $(".authority-toggle").click(function(){
        $(this).siblings(".treeview-menu").slideToggle("fast");
        $(this).find(".fa-angle-left").toggleClass("rotate");
    });
});
</script>

<style>
.rotate {
    transform: rotate(-90deg);
    transition: transform 0.3s ease;
}
</style>

<div class="content-wrapper">