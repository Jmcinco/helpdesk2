<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('auth/login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::login');
$routes->get('auth/googleLogin', 'AuthController::googleLogin');
$routes->get('googleLogout', 'AuthController::googleLogout');
$routes->get('auth/googleCallBack', 'AuthController::googleCallBack');

// Employee Routes
$routes->get('EmployeeDashboard', 'EmployeeController::employeeDashboard');
$routes->get('KnowledgeBasedDashboard', 'EmployeeController::knowledgeBasedDashboard');
$routes->get('employee/getPublishedKnowledgeBase', 'EmployeeController::getPublishedKnowledgeBase');
$routes->get('employee/getKnowledgeCategories', 'EmployeeController::getKnowledgeCategories');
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
$routes->get('employee/printFeedback/(:num)', 'EmployeeController::printFeedback/$1');

// Employee Notification Routes
$routes->get('getNotifications', 'EmployeeController::getNotifications');
$routes->post('markNotificationRead/(:num)', 'EmployeeController::markNotificationRead/$1');
$routes->post('markAllNotificationsRead', 'EmployeeController::markAllNotificationsRead');

// CPM Checklist Submission Routes (Employee)
$routes->get('employee/cpmSubmission', 'EmployeeController::cpmSubmission');
$routes->get('employee/getPendingCpmChecklists', 'EmployeeController::getPendingCpmChecklists');
$routes->post('employee/submitCpmChecklist', 'EmployeeController::submitCpmChecklist');
$routes->get('employee/viewCpmChecklist/(:num)', 'EmployeeController::viewCpmChecklist/$1');
$routes->get('employee/viewSubmittedPdf/(:num)', 'EmployeeController::viewSubmittedPdf/$1');
$routes->get('employee/viewTechnicalSignedPdf/(:num)', 'EmployeeController::viewTechnicalSignedPdf/$1');
$routes->get('employee/getChecklistPdf/(:num)', 'EmployeeController::getChecklistPdf/$1');
$routes->get('employee/downloadCpmChecklist/(:num)', 'EmployeeController::downloadCpmChecklist/$1');
$routes->get('employee/downloadCpmChecklistPdf/(:num)', 'EmployeeController::downloadCpmChecklistPdf/$1');
$routes->get('employee/getCpmChecklistPdf/(:num)', 'EmployeeController::getCpmChecklistPdf/$1');

// Technical Team Routes
$routes->get('TechnicalTeamDashboard', 'TechnicalController::index');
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
$routes->get('TechnicalCreateTicket', 'TechnicalController::createTicket');
$routes->post('technical/submitTicket', 'TechnicalController::submitTicket');
$routes->get('technical/getCreatedTickets', 'TechnicalController::getCreatedTickets');
$routes->get('technical/escalatedTickets', 'TechnicalController::escalatedTickets');
$routes->get('technical/getEscalatedTickets', 'TechnicalController::getEscalatedTickets');
$routes->post('technical/saveEscalatedTicketSupport', 'TechnicalController::saveEscalatedTicketSupport');

// Technical Team Notification Routes
$routes->get('technical/getNotifications', 'TechnicalController::getNotifications');
$routes->post('technical/markNotificationRead/(:num)', 'TechnicalController::markNotificationRead/$1');
$routes->post('technical/markAllNotificationsRead', 'TechnicalController::markAllNotificationsRead');

// Technical Team Client Feedback Routes
$routes->get('technical/clientFeedback', 'TechnicalController::clientFeedback');
$routes->get('technical/getAllFeedbacks', 'TechnicalController::getAllFeedbacks');

// Knowledge Base Routes (Technical Team)
$routes->get('KnowledgeBasedCreation', 'TechnicalController::knowledgeBaseCreation');
$routes->get('technical/getAllKnowledgeBase', 'TechnicalController::getAllKnowledgeBase');
$routes->get('technical/getKnowledgeBaseById', 'TechnicalController::getKnowledgeBaseById');
$routes->get('technical/getKnowledgeCategories', 'TechnicalController::getKnowledgeCategories');
$routes->post('technical/createKnowledgeBase', 'TechnicalController::createKnowledgeBase');
$routes->post('technical/updateKnowledgeBase', 'TechnicalController::updateKnowledgeBase');
$routes->delete('technical/deleteKnowledgeBase/(:num)', 'TechnicalController::deleteKnowledgeBase/$1');
$routes->post('technical/publishKnowledgeBase', 'TechnicalController::publishKnowledgeBase');
$routes->post('technical/publishSubject', 'TechnicalController::publishSubject');
$routes->post('technical/unpublishSubject', 'TechnicalController::unpublishSubject');

// ICT Assets Routes (Technical Team)
$routes->get('ICTAssetsCreation', 'TechnicalController::ictAssetsCreation');
$routes->get('technical/getAllAssets', 'TechnicalController::getAllAssets');
$routes->get('technical/getAssetDetails/(:num)', 'TechnicalController::getAssetDetails/$1');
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

// Default Fields Configuration Routes (Technical Team)
$routes->get('technical/getDefaultFieldsConfig', 'TechnicalController::getDefaultFieldsConfig');
$routes->post('technical/updateDefaultFieldConfig', 'TechnicalController::updateDefaultFieldConfig');

// Custom Fields Routes (Technical Team)
$routes->post('technical/createAssetCustomField', 'TechnicalController::createAssetCustomField');
$routes->post('technical/updateAssetCustomField', 'TechnicalController::updateAssetCustomField');
$routes->delete('technical/deleteAssetCustomField/(:num)', 'TechnicalController::deleteAssetCustomField/$1');

// Data Center Monitoring Routes (Technical Team)
$routes->get('DataCenterMonitoring', 'TechnicalController::dataCenterMonitoring');
$routes->get('technical/getAllDataCenterRecords', 'TechnicalController::getAllDataCenterRecords');
$routes->post('technical/createDataCenterRecord', 'TechnicalController::createDataCenterRecord');
$routes->post('technical/updateDataCenterRecord', 'TechnicalController::updateDataCenterRecord');
$routes->delete('technical/deleteDataCenterRecord/(:num)', 'TechnicalController::deleteDataCenterRecord/$1');

// Firewall Monitoring Routes (Technical Team)
$routes->get('FirewallMonitoring', 'TechnicalController::firewallMonitoring');
$routes->get('technical/getAllFirewallRecords', 'TechnicalController::getAllFirewallRecords');
$routes->post('technical/createFirewallRecord', 'TechnicalController::createFirewallRecord');
$routes->post('technical/updateFirewallRecord', 'TechnicalController::updateFirewallRecord');
$routes->delete('technical/deleteFirewallRecord/(:num)', 'TechnicalController::deleteFirewallRecord/$1');

// Application Server Monitoring Routes (Technical Team)
$routes->get('ApplicationServerMonitoring', 'TechnicalController::applicationServerMonitoring');
$routes->get('technical/getAllApplicationServerRecords', 'TechnicalController::getAllApplicationServerRecords');
$routes->post('technical/createApplicationServerRecord', 'TechnicalController::createApplicationServerRecord');
$routes->post('technical/updateApplicationServerRecord', 'TechnicalController::updateApplicationServerRecord');
$routes->delete('technical/deleteApplicationServerRecord/(:num)', 'TechnicalController::deleteApplicationServerRecord/$1');

// Network Server Monitoring Routes (Technical Team)
$routes->get('NetworkServerMonitoring', 'TechnicalController::networkServerMonitoring');
$routes->get('technical/getAllNetworkServerRecords', 'TechnicalController::getAllNetworkServerRecords');
$routes->post('technical/createNetworkServerRecord', 'TechnicalController::createNetworkServerRecord');
$routes->post('technical/updateNetworkServerRecord', 'TechnicalController::updateNetworkServerRecord');
$routes->delete('technical/deleteNetworkServerRecord/(:num)', 'TechnicalController::deleteNetworkServerRecord/$1');

// Network Switch Monitoring Routes (Technical Team)
$routes->get('NetworkSwitchMonitoring', 'TechnicalController::networkSwitchMonitoring');
$routes->get('technical/getNetworkSwitchAssets', 'TechnicalController::getNetworkSwitchAssets');
$routes->get('technical/getAllNetworkSwitchRecords', 'TechnicalController::getAllNetworkSwitchRecords');
$routes->post('technical/createNetworkSwitchRecord', 'TechnicalController::createNetworkSwitchRecord');
$routes->post('technical/updateNetworkSwitchRecord', 'TechnicalController::updateNetworkSwitchRecord');
$routes->delete('technical/deleteNetworkSwitchRecord/(:num)', 'TechnicalController::deleteNetworkSwitchRecord/$1');
$routes->post('technical/saveCpmChecklist', 'TechnicalController::saveCpmChecklist');
$routes->get('technical/printCpmChecklist/(:num)', 'TechnicalController::printCpmChecklist/$1');
$routes->get('technical/getAssetChecklistStatus/(:num)', 'TechnicalController::getAssetChecklistStatus/$1');
$routes->get('technical/viewCpmChecklistForSigning/(:num)', 'TechnicalController::viewCpmChecklistForSigning/$1');
$routes->post('technical/submitSignedCpmChecklist', 'TechnicalController::submitSignedCpmChecklist');
$routes->get('technical/viewSignedCpmChecklist/(:num)', 'TechnicalController::viewSignedCpmChecklist/$1');
$routes->get('technical/viewSubmittedCpmChecklist/(:num)', 'TechnicalController::viewSubmittedCpmChecklist/$1');
// ============================================================
// CMT2 Routes (Computer Maintenance Technologist II)
// ============================================================
// CMT2 Routes (Computer Maintenance Technologist II)
$routes->get('CMT2Dashboard', 'CMT2Controller::index');
$routes->get('CMT2/EscalatedTicketDashboard', 'CMT2Controller::escalatedTickets');
$routes->get('cmt2/escalatedTickets', 'CMT2Controller::escalatedTickets');
$routes->get('cmt2/getEscalatedTickets', 'CMT2Controller::getEscalatedTickets');
$routes->get('cmt2/getTicketDetails/(:num)', 'CMT2Controller::getTicketDetails/$1');
$routes->post('cmt2/saveTicketSupport', 'CMT2Controller::saveTicketSupport');
$routes->post('cmt2/updateProblemDescription', 'CMT2Controller::updateProblemDescription');
$routes->get('cmt2/printTSRForm/(:num)', 'CMT2Controller::printTSRForm/$1');

// ============================================================
// Head Routes (SDTH, DMTH, NMTH)
// ============================================================
$routes->get('HeadDashboard', 'HeadController::index');
$routes->get('head/AllTickets', 'HeadController::allTickets');
$routes->get('head/getAllTickets', 'HeadController::getAllTickets');
$routes->get('EscalatedTickets', 'HeadController::escalatedTickets');
$routes->get('head/getEscalatedTickets', 'HeadController::getEscalatedTickets');
$routes->post('head/acceptTicket/(:num)', 'HeadController::acceptTicket/$1');
$routes->get('head/getTicketStatistics', 'HeadController::getTicketStatistics');
$routes->get('head/getDashboardStats', 'HeadController::getDashboardStats');
$routes->get('head/getTeamTickets', 'HeadController::getTeamTickets');
$routes->get('head/getTicketDetails/(:num)', 'HeadController::getTicketDetails/$1');
$routes->post('head/updateProblemDescription', 'HeadController::updateProblemDescription');
$routes->post('head/saveTicketSupport', 'HeadController::saveTicketSupport');
$routes->get('head/printTSRForm/(:num)', 'HeadController::printTSRForm/$1');

// Knowledge Base Approval Routes (Head)
$routes->get('KnowledgeBasedApproval', 'HeadController::knowledgeBaseApproval');
$routes->get('head/getPendingKnowledgeBase', 'HeadController::getPendingKnowledgeBase');
$routes->post('head/approveKnowledgeBase', 'HeadController::approveKnowledgeBase');
$routes->post('head/rejectKnowledgeBase', 'HeadController::rejectKnowledgeBase');
$routes->post('head/approveSubject', 'HeadController::approveSubject');
$routes->post('head/rejectSubject', 'HeadController::rejectSubject');

// ============================================================
// Admin Routes
// ============================================================

// Audit Trail
$routes->get('AuditTrail', 'AdminController::index');
$routes->get('AuditTrail/getAuditTrail', 'AdminController::getAuditTrail');
$routes->get('AuditTrail/getUsers', 'AdminController::getUsers');
$routes->get('AuditTrail/getActionTypes', 'AdminController::getActionTypes');
$routes->get('AuditTrail/exportAuditTrail', 'AdminController::exportAuditTrail');

// User Management
$routes->get('UserManagement', 'AdminController::userManagement');
$routes->get('admin/getAllUsers', 'AdminController::getAllUsers');
$routes->get('admin/getDivisions', 'AdminController::getDivisions');
$routes->get('admin/getPositions', 'AdminController::getPositions');
$routes->get('admin/getUserDetails/(:num)', 'AdminController::getUserDetails/$1');
$routes->post('admin/createUser', 'AdminController::createUser');
$routes->post('admin/updateUser', 'AdminController::updateUser');

// Data Management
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

// Default Fields Configuration Routes (Admin)
$routes->get('admin/getDefaultFieldsConfig', 'AdminController::getDefaultFieldsConfig');
$routes->post('admin/updateDefaultFieldConfig', 'AdminController::updateDefaultFieldConfig');

// ============================================================
// Chat Routes
// ============================================================
$routes->post('chat/start', 'ChatController::startSession');
$routes->post('chat/send', 'ChatController::sendMessage');
$routes->get('chat/messages/(:num)', 'ChatController::getMessages/$1');
$routes->post('chat/poll', 'ChatController::pollMessages');
$routes->post('chat/close', 'ChatController::closeSession');
$routes->get('chat/active', 'ChatController::getActiveSession');
$routes->get('chat/support/sessions', 'ChatController::getSupportSessions');
$routes->post('chat/support/accept', 'ChatController::acceptSession');

