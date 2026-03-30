<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('auth/login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::login');
$routes->get('auth/login', 'AuthController::login');
$routes->get('auth/googleLogin', 'AuthController::googleLogin');
$routes->get('googleLogout', 'AuthController::googleLogout');
$routes->get('auth/googleCallBack', 'AuthController::googleCallBack');
$routes->get('EmployeeDashboard', 'EmployeeController::employeeDashboard');
$routes->get('KnowledgeBasedDashboard', 'EmployeeController::knowledgeBasedDashboard');
$routes->get('employee/getPublishedKnowledgeBase', 'EmployeeController::getPublishedKnowledgeBase');
$routes->get('employee/getKnowledgeCategories', 'EmployeeController::getKnowledgeCategories');
$routes->get('TechnicalTeamDashboard', 'TechnicalController::index');
$routes->get('HeadDashboard', 'HeadController::index');
$routes->get('CreateTicket', 'EmployeeController::createTicket');
$routes->get('searchAsset', 'EmployeeController::searchAsset');
$routes->post('submitTicket', 'EmployeeController::submitTicket');
$routes->get('getMyTickets', 'EmployeeController::getMyTickets');
$routes->get('employee/getTicketDetails/(:num)', 'EmployeeController::getTicketDetails/$1');
$routes->get('employee/printTSRForm/(:num)', 'EmployeeController::printTSRForm/$1');

// Client Feedback Routes
$routes->get('ClientFeedback', 'EmployeeController::clientFeedback');
$routes->get('employee/clientFeedback', 'EmployeeController::clientFeedback');
$routes->get('employee/getClosedTickets', 'EmployeeController::getClosedTickets');
$routes->post('employee/submitFeedback', 'EmployeeController::submitFeedback');
$routes->get('employee/getFeedback/(:num)', 'EmployeeController::getFeedback/$1');

// Notification Routes
$routes->get('getNotifications', 'EmployeeController::getNotifications');
$routes->post('markNotificationRead/(:num)', 'EmployeeController::markNotificationRead/$1');
$routes->post('markAllNotificationsRead', 'EmployeeController::markAllNotificationsRead');

// Technical Team Routes
$routes->get('AllTickets', 'TechnicalController::allTickets');
$routes->get('getAllTickets', 'TechnicalController::getAllTickets');
$routes->get('MyTickets', 'TechnicalController::myTickets');
$routes->get('technical/getMyTickets', 'TechnicalController::getMyTickets');
$routes->get('technical/getTicketStatistics', 'TechnicalController::getTicketStatistics');
$routes->get('technical/getDashboardStats', 'TechnicalController::getDashboardStats');
$routes->get('technical/getTechnicianStats', 'TechnicalController::getTechnicianStats');
$routes->get('technical/getTeamTickets', 'TechnicalController::getTeamTickets');
$routes->get('getTicketDetails/(:num)', 'TechnicalController::getTicketDetails/$1');
$routes->post('acceptTicket/(:num)', 'TechnicalController::acceptTicket/$1');
$routes->post('technical/saveTicketSupport', 'TechnicalController::saveTicketSupport');
$routes->post('technical/updateTicketStatus', 'TechnicalController::updateTicketStatus');
$routes->post('technical/updateProblemDescription', 'TechnicalController::updateProblemDescription');
$routes->post('technical/updateTicketCategory', 'TechnicalController::updateTicketCategory');
$routes->get('technical/printTSRForm/(:num)', 'TechnicalController::printTSRForm/$1');

// Technical Team Notification Routes
$routes->get('technical/getNotifications', 'TechnicalController::getNotifications');
$routes->post('technical/markNotificationRead/(:num)', 'TechnicalController::markNotificationRead/$1');
$routes->post('technical/markAllNotificationsRead', 'TechnicalController::markAllNotificationsRead');

// Knowledge Base Routes (Technical Team)
$routes->get('KnowledgeBasedCreation', 'TechnicalController::knowledgeBaseCreation');
$routes->get('technical/getAllKnowledgeBase', 'TechnicalController::getAllKnowledgeBase');
$routes->get('technical/getKnowledgeCategories', 'TechnicalController::getKnowledgeCategories');
$routes->post('technical/createKnowledgeBase', 'TechnicalController::createKnowledgeBase');
$routes->post('technical/updateKnowledgeBase', 'TechnicalController::updateKnowledgeBase');
$routes->delete('technical/deleteKnowledgeBase/(:num)', 'TechnicalController::deleteKnowledgeBase/$1');

// ICT Assets Routes (Technical Team)
$routes->get('ICTAssetsCreation', 'TechnicalController::ictAssetsCreation');
$routes->get('technical/getAllAssets', 'TechnicalController::getAllAssets');
$routes->get('technical/getAssetCategories', 'TechnicalController::getAssetCategories');
$routes->get('technical/getBrands', 'TechnicalController::getBrands');
$routes->get('technical/getOperatingSystems', 'TechnicalController::getOperatingSystems');
$routes->get('technical/getHardwareTypes', 'TechnicalController::getHardwareTypes');
$routes->get('technical/getAssetCustomFields', 'TechnicalController::getAssetCustomFields');
$routes->get('technical/getCustomFieldLookupOptions/(:num)', 'TechnicalController::getCustomFieldLookupOptions/$1');
$routes->get('technical/searchUsers', 'TechnicalController::searchUsers');
$routes->post('technical/createAsset', 'TechnicalController::createAsset');
$routes->post('technical/updateAsset', 'TechnicalController::updateAsset');
$routes->delete('technical/deleteAsset/(:num)', 'TechnicalController::deleteAsset/$1');
$routes->post('technical/publishKnowledgeBase', 'TechnicalController::publishKnowledgeBase');
$routes->get('technical/getAssetDetails/(:num)', 'TechnicalController::getAssetDetails/$1');
// Subject-level publishing routes
$routes->post('technical/publishSubject', 'TechnicalController::publishSubject');
$routes->post('technical/unpublishSubject', 'TechnicalController::unpublishSubject');

// Knowledge Base Approval Routes (Technical Heads)
$routes->get('KnowledgeBasedApproval', 'HeadController::knowledgeBaseApproval');
$routes->get('head/getPendingKnowledgeBase', 'HeadController::getPendingKnowledgeBase');
$routes->post('head/approveKnowledgeBase', 'HeadController::approveKnowledgeBase');
$routes->post('head/rejectKnowledgeBase', 'HeadController::rejectKnowledgeBase');
// Subject-level approval routes
$routes->post('head/approveSubject', 'HeadController::approveSubject');
$routes->post('head/rejectSubject', 'HeadController::rejectSubject');

// Head Routes (for SDTH, DMTH, NMTH)
$routes->get('head/AllTickets', 'HeadController::allTickets');
$routes->get('EscalatedTickets', 'HeadController::escalatedTickets');
$routes->get('head/getEscalatedTickets', 'HeadController::getEscalatedTickets');
$routes->get('head/getAllTickets', 'HeadController::getAllTickets');
$routes->post('head/acceptTicket/(:num)', 'HeadController::acceptTicket/$1');
$routes->get('head/getTicketStatistics', 'HeadController::getTicketStatistics');
$routes->get('head/getDashboardStats', 'HeadController::getDashboardStats');
$routes->get('head/getTeamTickets', 'HeadController::getTeamTickets');
$routes->get('head/getTicketDetails/(:num)', 'HeadController::getTicketDetails/$1');
$routes->post('head/updateProblemDescription', 'HeadController::updateProblemDescription');
$routes->post('head/saveTicketSupport', 'HeadController::saveTicketSupport');
$routes->get('head/printTSRForm/(:num)', 'HeadController::printTSRForm/$1');

// Chat routes
$routes->post('chat/start', 'ChatController::startSession');
$routes->post('chat/send', 'ChatController::sendMessage');
$routes->get('chat/messages/(:num)', 'ChatController::getMessages/$1');
$routes->post('chat/poll', 'ChatController::pollMessages');
$routes->post('chat/close', 'ChatController::closeSession');
$routes->get('chat/active', 'ChatController::getActiveSession');
$routes->get('chat/support/sessions', 'ChatController::getSupportSessions');
$routes->post('chat/support/accept', 'ChatController::acceptSession');

// Admin Routes - Audit Trail
$routes->get('AuditTrail', 'AdminController::index');
$routes->get('AuditTrail/getAuditTrail', 'AdminController::getAuditTrail');
$routes->get('AuditTrail/getUsers', 'AdminController::getUsers');
$routes->get('AuditTrail/getActionTypes', 'AdminController::getActionTypes');
$routes->get('AuditTrail/exportAuditTrail', 'AdminController::exportAuditTrail');

// Admin Routes - User Management
$routes->get('UserManagement', 'AdminController::userManagement');
$routes->get('admin/getAllUsers', 'AdminController::getAllUsers');
$routes->get('admin/getDivisions', 'AdminController::getDivisions');
$routes->get('admin/getPositions', 'AdminController::getPositions');
$routes->get('admin/getUserDetails/(:num)', 'AdminController::getUserDetails/$1');
$routes->post('admin/createUser', 'AdminController::createUser');
$routes->post('admin/updateUser', 'AdminController::updateUser');

// Admin Routes - Data Management
$routes->get('DataManagement', 'AdminController::dataManagement');
$routes->get('admin/getAssetDetails/(:num)', 'AdminController::getAssetDetails/$1');
$routes->get('admin/getAssetCategories', 'AdminController::getAssetCategories');
$routes->get('admin/getAssetCustomFields', 'AdminController::getAssetCustomFields');
$routes->post('admin/createAssetCustomField', 'AdminController::createAssetCustomField');
$routes->post('admin/updateAssetCustomField', 'AdminController::updateAssetCustomField');
$routes->delete('admin/deleteAssetCustomField/(:num)', 'AdminController::deleteAssetCustomField/$1');
$routes->get('admin/getCustomFieldLookupOptions/(:num)', 'AdminController::getCustomFieldLookupOptions/$1');

$routes->get('admin/getHardwareTypes', 'AdminController::getHardwareTypes');
$routes->post('admin/createHardwareType', 'AdminController::createHardwareType');
$routes->post('admin/updateHardwareType', 'AdminController::updateHardwareType');
$routes->delete('admin/deleteHardwareType/(:num)', 'AdminController::deleteHardwareType/$1');