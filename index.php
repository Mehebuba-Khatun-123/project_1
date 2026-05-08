<?php
// $root_path =$_SERVER['REQUEST_URI'];
// if($root_path === '/'){
//     require_once"frontend/index.php";
// }
$request = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
switch ($request) {
    // frontend 
    case '/':
        require_once __DIR__ . '/frontend/index.php';
        break;
        case '/about':
        require_once __DIR__ . '/frontend/about.php';
        break;
        case '/contact':
        require_once __DIR__ . '/frontend/contact.php';
        break;
        case '/articles':
        require_once __DIR__ . '/frontend/articles.php';
        break;
       
        // backend
    case '/admin/dashboard':
        require_once __DIR__ . '/backend/dashboard.php';
        break;
    case '/register':
        require_once __DIR__ . '/backend/register.php';
        break;
    case '/admin/login':
        require_once __DIR__ . '/backend/user_login.php';
        break;
    case '/migration':
        require_once __DIR__ . '/backend/migration.php';
        break;
     case '/db_connection':
        require_once __DIR__ . '/backend/includes/db_connection.php';
        break;
    case '/login':
            require_once __DIR__ ."/backend/login.php";
            break;
    case '/admin/profile':
        require_once __DIR__ . '/backend/admin_profile.php';
        break ;
    case '/admin/Error-404':
            require_once __DIR__ ."/backend/404.php";
            break;
    case '/admin/blank':
        require_once __DIR__ ."/backend/blank.php";
        break;
    case '/admin/logout':
        require_once __DIR__ ."/backend/logout.php";
        break;
            case '/admin/contacts':
        require_once __DIR__ ."/backend/includes/categories/contact.php";
        break;
    case '/admin/category':
        require_once __DIR__ ."/backend/includes/categories/category.php";
        break;
    case '/admin/posts':
        require_once __DIR__ ."/backend/includes/categories/post.php";
        break;
    case '/admin/form-basics':
        require_once __DIR__ ."/backend/includes/Forms/form_basics.php";
        break;
    case '/admin/form-advanceds':
        require_once __DIR__ ."/backend/includes/Forms/form_advanceds.php";
        break;
    case '/admin/users-tables':
        require_once __DIR__ ."/backend/includes/Tables/users-tables.php";
        break;
    case '/admin/datatables':
        require_once __DIR__ ."/backend/includes/Tables/datatables.php";
        break;
    case '/admin/admin-tables':
        require_once __DIR__ ."/backend/includes/Tables/admin-tables.php";
        break;
    default:
    http_response_code(404);
       require_once __DIR__ . '/frontend/404.php';
break;
}
?> 