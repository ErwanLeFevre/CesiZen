<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_wdt/styles' => [[['_route' => '_wdt_stylesheet', '_controller' => 'web_profiler.controller.profiler::toolbarStylesheetAction'], null, null, null, false, false, null]],
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/admin' => [[['_route' => 'app_admin_dashboard', '_controller' => 'App\\Controller\\AdminController::dashboard'], null, null, null, false, false, null]],
        '/admin/utilisateurs' => [[['_route' => 'app_admin_users', '_controller' => 'App\\Controller\\AdminController::users'], null, null, null, false, false, null]],
        '/admin/utilisateurs/nouveau' => [[['_route' => 'app_admin_user_new', '_controller' => 'App\\Controller\\AdminController::newUser'], null, null, null, false, false, null]],
        '/admin/articles' => [[['_route' => 'app_admin_articles', '_controller' => 'App\\Controller\\AdminController::articles'], null, null, null, false, false, null]],
        '/admin/articles/nouveau' => [[['_route' => 'app_admin_article_new', '_controller' => 'App\\Controller\\AdminController::newArticle'], null, null, null, false, false, null]],
        '/admin/exercices' => [[['_route' => 'app_admin_exercises', '_controller' => 'App\\Controller\\AdminController::exercises'], null, null, null, false, false, null]],
        '/admin/exercices/nouveau' => [[['_route' => 'app_admin_exercise_new', '_controller' => 'App\\Controller\\AdminController::newExercise'], null, null, null, false, false, null]],
        '/admin/emotions' => [[['_route' => 'app_admin_emotions', '_controller' => 'App\\Controller\\AdminController::emotions'], null, null, null, false, false, null]],
        '/admin/emotions/nouvelle' => [[['_route' => 'app_admin_emotion_new', '_controller' => 'App\\Controller\\AdminController::newEmotion'], null, null, null, false, false, null]],
        '/admin/diagnostic' => [[['_route' => 'app_admin_diagnostic', '_controller' => 'App\\Controller\\AdminController::diagnostic'], null, null, null, false, false, null]],
        '/admin/diagnostic/resultats/nouveau' => [[['_route' => 'app_admin_resultat_new', '_controller' => 'App\\Controller\\AdminController::newResultat'], null, null, null, false, false, null]],
        '/admin/diagnostic/evenements' => [[['_route' => 'app_admin_evenements', '_controller' => 'App\\Controller\\AdminController::evenements'], null, null, null, false, false, null]],
        '/admin/diagnostic/evenements/sauvegarder' => [[['_route' => 'app_admin_evenements_save', '_controller' => 'App\\Controller\\AdminController::saveEvenements'], null, ['POST' => 0], null, false, false, null]],
        '/articles' => [[['_route' => 'app_articles', '_controller' => 'App\\Controller\\ArticleController::index'], null, null, null, false, false, null]],
        '/bilan' => [[['_route' => 'app_bilan', '_controller' => 'App\\Controller\\BilanController::index'], null, null, null, false, false, null]],
        '/bilan/questionnaire' => [[['_route' => 'app_bilan_questionnaire', '_controller' => 'App\\Controller\\BilanController::questionnaire'], null, null, null, false, false, null]],
        '/bilan/submit' => [[['_route' => 'app_bilan_submit', '_controller' => 'App\\Controller\\BilanController::submit'], null, ['POST' => 0], null, false, false, null]],
        '/exercices' => [[['_route' => 'app_exercises', '_controller' => 'App\\Controller\\ExerciseController::index'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/connexion' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/inscription' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\SecurityController::register'], null, null, null, false, false, null]],
        '/deconnexion' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:98)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:134)'
                                .'|router(*:148)'
                                .'|exception(?'
                                    .'|(*:168)'
                                    .'|\\.css(*:181)'
                                .')'
                            .')'
                            .'|(*:191)'
                        .')'
                    .')'
                .')'
                .'|/a(?'
                    .'|dmin/(?'
                        .'|utilisateurs/([^/]++)/(?'
                            .'|modifier(*:248)'
                            .'|toggle(*:262)'
                            .'|supprimer(*:279)'
                        .')'
                        .'|articles/([^/]++)/(?'
                            .'|modifier(*:317)'
                            .'|supprimer(*:334)'
                        .')'
                        .'|e(?'
                            .'|xercices/([^/]++)/(?'
                                .'|modifier(*:376)'
                                .'|toggle(*:390)'
                                .'|supprimer(*:407)'
                            .')'
                            .'|motions/([^/]++)/(?'
                                .'|modifier(*:444)'
                                .'|toggle(*:458)'
                                .'|supprimer(*:475)'
                            .')'
                        .')'
                        .'|diagnostic/resultats/([^/]++)/(?'
                            .'|modifier(*:526)'
                            .'|supprimer(*:543)'
                        .')'
                    .')'
                    .'|rticles/([^/]++)(?'
                        .'|(*:572)'
                        .'|/favori(*:587)'
                    .')'
                .')'
                .'|/bilan/resultat/([^/]++)(*:621)'
                .'|/exercices/([^/]++)(*:648)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        98 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        134 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        148 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        168 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        181 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        191 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        248 => [[['_route' => 'app_admin_user_edit', '_controller' => 'App\\Controller\\AdminController::editUser'], ['id'], null, null, false, false, null]],
        262 => [[['_route' => 'app_admin_user_toggle', '_controller' => 'App\\Controller\\AdminController::toggleUser'], ['id'], ['POST' => 0], null, false, false, null]],
        279 => [[['_route' => 'app_admin_user_delete', '_controller' => 'App\\Controller\\AdminController::deleteUser'], ['id'], ['POST' => 0], null, false, false, null]],
        317 => [[['_route' => 'app_admin_article_edit', '_controller' => 'App\\Controller\\AdminController::editArticle'], ['id'], null, null, false, false, null]],
        334 => [[['_route' => 'app_admin_article_delete', '_controller' => 'App\\Controller\\AdminController::deleteArticle'], ['id'], ['POST' => 0], null, false, false, null]],
        376 => [[['_route' => 'app_admin_exercise_edit', '_controller' => 'App\\Controller\\AdminController::editExercise'], ['id'], null, null, false, false, null]],
        390 => [[['_route' => 'app_admin_exercise_toggle', '_controller' => 'App\\Controller\\AdminController::toggleExercise'], ['id'], ['POST' => 0], null, false, false, null]],
        407 => [[['_route' => 'app_admin_exercise_delete', '_controller' => 'App\\Controller\\AdminController::deleteExercise'], ['id'], ['POST' => 0], null, false, false, null]],
        444 => [[['_route' => 'app_admin_emotion_edit', '_controller' => 'App\\Controller\\AdminController::editEmotion'], ['id'], null, null, false, false, null]],
        458 => [[['_route' => 'app_admin_emotion_toggle', '_controller' => 'App\\Controller\\AdminController::toggleEmotion'], ['id'], ['POST' => 0], null, false, false, null]],
        475 => [[['_route' => 'app_admin_emotion_delete', '_controller' => 'App\\Controller\\AdminController::deleteEmotion'], ['id'], ['POST' => 0], null, false, false, null]],
        526 => [[['_route' => 'app_admin_resultat_edit', '_controller' => 'App\\Controller\\AdminController::editResultat'], ['id'], null, null, false, false, null]],
        543 => [[['_route' => 'app_admin_resultat_delete', '_controller' => 'App\\Controller\\AdminController::deleteResultat'], ['id'], ['POST' => 0], null, false, false, null]],
        572 => [[['_route' => 'app_article_show', '_controller' => 'App\\Controller\\ArticleController::show'], ['slug'], null, null, false, true, null]],
        587 => [[['_route' => 'app_article_toggle_favorite', '_controller' => 'App\\Controller\\ArticleController::toggleFavorite'], ['slug'], ['POST' => 0], null, false, false, null]],
        621 => [[['_route' => 'app_bilan_result', '_controller' => 'App\\Controller\\BilanController::result'], ['id'], null, null, false, true, null]],
        648 => [
            [['_route' => 'app_exercise_show', '_controller' => 'App\\Controller\\ExerciseController::show'], ['slug'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
