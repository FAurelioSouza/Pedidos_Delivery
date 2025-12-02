<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rotas públicas
$routes->get('/', 'Home::index');
$routes->get('pedido', 'Pedido::index');
$routes->post('pedido/finalizar', 'Pedido::finalizar');
$routes->get('pedido/sucesso/(:num)', 'Pedido::sucesso/$1');

// Rota para servir imagens de upload
$routes->get('uploads/produtos/(:any)', function($filename) {
    $path = WRITEPATH . 'uploads/produtos/' . $filename;
    if (file_exists($path)) {
        $mime = mime_content_type($path);
        header('Content-Type: ' . $mime);
        readfile($path);
        exit;
    }
    throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
});

// Rotas do Admin
$routes->group('admin', function($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('login', 'Admin::login');
    $routes->post('authenticate', 'Admin::authenticate');
    $routes->get('logout', 'Admin::logout');
    $routes->get('dashboard', 'Admin::dashboard');
    
    // Rotas de Categorias
    $routes->get('categorias', 'AdminCategorias::index');
    $routes->get('categorias/nova', 'AdminCategorias::nova');
    $routes->post('categorias/salvar', 'AdminCategorias::salvar');
    $routes->get('categorias/editar/(:num)', 'AdminCategorias::editar/$1');
    $routes->post('categorias/atualizar/(:num)', 'AdminCategorias::atualizar/$1');
    $routes->get('categorias/excluir/(:num)', 'AdminCategorias::excluir/$1');
    $routes->post('categorias/toggle/(:num)', 'AdminCategorias::toggle/$1');
    
    // Rotas de Produtos
    $routes->get('produtos', 'AdminProdutos::index');
    $routes->get('produtos/novo', 'AdminProdutos::novo');
    $routes->post('produtos/salvar', 'AdminProdutos::salvar');
    $routes->get('produtos/editar/(:num)', 'AdminProdutos::editar/$1');
    $routes->post('produtos/atualizar/(:num)', 'AdminProdutos::atualizar/$1');
    $routes->get('produtos/excluir/(:num)', 'AdminProdutos::excluir/$1');
    $routes->post('produtos/toggle/(:num)', 'AdminProdutos::toggle/$1');
    
    // Rotas de Pedidos
    $routes->get('pedidos', 'AdminPedidos::index');
    $routes->get('pedidos/dashboard', 'AdminPedidos::dashboard');
    $routes->get('pedidos/detalhes/(:num)', 'AdminPedidos::detalhes/$1');
    $routes->post('pedidos/alterar-status/(:num)', 'AdminPedidos::alterarStatus/$1');
    $routes->get('pedidos/imprimir/(:num)', 'AdminPedidos::imprimir/$1');
});
