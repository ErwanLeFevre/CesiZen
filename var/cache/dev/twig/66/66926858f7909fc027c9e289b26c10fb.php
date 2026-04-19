<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/base_admin.html.twig */
class __TwigTemplate_803929c5d254d62ad1497be0774b9efb extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'page_title' => [$this, 'block_page_title'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/base_admin.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/base_admin.html.twig"));

        // line 2
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 7
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield " – CESIZen</title>
    <link rel=\"stylesheet\" href=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/app.css"), "html", null, true);
        yield "\">
    <style>
    /* ── Layout Admin ─────────────────────────────────────── */
    body { display:flex; min-height:100vh; background:var(--bg-page); }

    .admin-wrapper { display:flex; width:100%; min-height:100vh; }

    /* ── Sidebar ──────────────────────────────────────────── */
    .admin-sidebar {
        width:240px; min-height:100vh; flex-shrink:0;
        background:white; border-right:2px solid var(--border-color);
        display:flex; flex-direction:column;
        position:sticky; top:0; height:100vh; overflow-y:auto;
    }

    .admin-sidebar-logo {
        padding:1.25rem 1.25rem 1rem;
        border-bottom:2px solid var(--border-color);
    }

    .admin-nav { padding:.75rem .75rem 1.5rem; display:flex; flex-direction:column; flex:1; }

    .admin-nav-section {
        font-size:.65rem; font-weight:800; color:var(--text-muted);
        text-transform:uppercase; letter-spacing:1.5px;
        padding:.75rem .5rem .35rem; margin-top:.25rem;
    }

    .admin-nav-link {
        display:flex; align-items:center; gap:.6rem;
        padding:.55rem .75rem; border-radius:var(--radius-sm);
        color:var(--text-dark); font-weight:600; font-size:.85rem;
        text-decoration:none; transition:all .2s; margin-bottom:.1rem;
    }
    .admin-nav-link:hover { background:var(--green-mint); color:var(--green-dark); }
    .admin-nav-link.active { background:var(--green-primary); color:white; }
    .admin-nav-icon { font-size:1rem; width:20px; text-align:center; }

    /* ── Main content ─────────────────────────────────────── */
    .admin-main { flex:1; min-width:0; display:flex; flex-direction:column; }

    .admin-topbar {
        background:white; border-bottom:2px solid var(--border-color);
        padding:.75rem 1.5rem; display:flex; align-items:center;
        justify-content:space-between; gap:1rem; position:sticky; top:0; z-index:50;
    }
    .admin-topbar-title { font-size:1.1rem; font-weight:900; color:var(--green-dark); }
    .admin-topbar-user  { font-size:.8rem; color:var(--text-muted); }

    .admin-content { padding:1.5rem; flex:1; }

    /* ── Stat cards ───────────────────────────────────────── */
    .stat-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:1rem; margin-bottom:1.5rem; }
    .stat-card {
        background:white; border-radius:var(--radius-md);
        padding:1.25rem; box-shadow:var(--shadow-sm);
        border-top:4px solid var(--green-primary); text-align:center;
        text-decoration:none; transition:transform var(--transition);
    }
    .stat-card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
    .stat-card .num { font-size:2.5rem; font-weight:900; color:var(--green-primary); line-height:1; }
    .stat-card .lbl { font-size:.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:.5px; margin-top:.35rem; }

    /* ── Tables ───────────────────────────────────────────── */
    .admin-table-wrap { background:white; border-radius:var(--radius-lg); box-shadow:var(--shadow-sm); overflow:hidden; }
    .admin-table { width:100%; border-collapse:collapse; }
    .admin-table thead { background:var(--green-primary); color:white; }
    .admin-table th { padding:.75rem 1rem; text-align:left; font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; font-weight:700; }
    .admin-table td { padding:.75rem 1rem; border-bottom:1px solid var(--border-color); font-size:.875rem; vertical-align:middle; }
    .admin-table tr:last-child td { border-bottom:none; }
    .admin-table tr:hover td { background:var(--green-mint); }

    /* ── Badges ───────────────────────────────────────────── */
    .badge { display:inline-block; padding:.2rem .65rem; border-radius:12px; font-size:.72rem; font-weight:700; }
    .badge-success { background:#d4edda; color:#155724; }
    .badge-danger  { background:#f8d7da; color:#721c24; }
    .badge-warning { background:#fff3cd; color:#856404; }
    .badge-info    { background:#d1ecf1; color:#0c5460; }
    .badge-admin   { background:var(--yellow-light); color:var(--yellow-dark); }

    /* ── Page header ──────────────────────────────────────── */
    .page-header {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;
    }
    .page-header h1 { font-size:1.4rem; font-weight:900; color:var(--green-dark); }

    /* ── Forms ────────────────────────────────────────────── */
    .admin-form-card { background:white; border-radius:var(--radius-lg); padding:2rem; box-shadow:var(--shadow-sm); max-width:700px; }

    /* ── Responsive ───────────────────────────────────────── */
    @media(max-width:768px) {
        .admin-sidebar { display:none; }
        .admin-content { padding:1rem; }
    }
    </style>
    ";
        // line 104
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 105
        yield "</head>
<body>
<div class=\"admin-wrapper\">

    ";
        // line 110
        yield "    ";
        yield from $this->load("admin/_sidebar.html.twig", 110)->unwrap()->yield($context);
        // line 111
        yield "
    ";
        // line 113
        yield "    <div class=\"admin-main\">

        ";
        // line 116
        yield "        <div class=\"admin-topbar\">
            <div class=\"admin-topbar-title\">";
        // line 117
        yield from $this->unwrap()->yieldBlock('page_title', $context, $blocks);
        yield "</div>
            <div class=\"admin-topbar-user\">
                👤 ";
        // line 119
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 119, $this->source); })()), "user", [], "any", false, false, false, 119), "fullName", [], "any", false, false, false, 119), "html", null, true);
        yield " &nbsp;|&nbsp;
                <a href=\"";
        // line 120
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" style=\"color:var(--green-primary);\">← Site</a>
            </div>
        </div>

        ";
        // line 125
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 125, $this->source); })()), "flashes", ["success"], "method", false, false, false, 125));
        foreach ($context['_seq'] as $context["_key"] => $context["msg"]) {
            // line 126
            yield "            <div style=\"background:#d4edda;color:#155724;padding:.75rem 1.5rem;border-bottom:2px solid #c3e6cb;font-weight:600;\">✅ ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["msg"], "html", null, true);
            yield "</div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['msg'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 128
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 128, $this->source); })()), "flashes", ["error"], "method", false, false, false, 128));
        foreach ($context['_seq'] as $context["_key"] => $context["msg"]) {
            // line 129
            yield "            <div style=\"background:#f8d7da;color:#721c24;padding:.75rem 1.5rem;border-bottom:2px solid #f5c6cb;font-weight:600;\">⚠️ ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["msg"], "html", null, true);
            yield "</div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['msg'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 131
        yield "
        ";
        // line 133
        yield "        <div class=\"admin-content\">
            ";
        // line 134
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 135
        yield "        </div>
    </div>

</div>
";
        // line 139
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 140
        yield "</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Admin";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 104
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 117
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        yield "Administration";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 134
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 139
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/base_admin.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  347 => 139,  325 => 134,  302 => 117,  280 => 104,  257 => 7,  244 => 140,  242 => 139,  236 => 135,  234 => 134,  231 => 133,  228 => 131,  219 => 129,  214 => 128,  205 => 126,  200 => 125,  193 => 120,  189 => 119,  184 => 117,  181 => 116,  177 => 113,  174 => 111,  171 => 110,  165 => 105,  163 => 104,  64 => 8,  60 => 7,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/admin/base_admin.html.twig #}
<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}Admin{% endblock %} – CESIZen</title>
    <link rel=\"stylesheet\" href=\"{{ asset('css/app.css') }}\">
    <style>
    /* ── Layout Admin ─────────────────────────────────────── */
    body { display:flex; min-height:100vh; background:var(--bg-page); }

    .admin-wrapper { display:flex; width:100%; min-height:100vh; }

    /* ── Sidebar ──────────────────────────────────────────── */
    .admin-sidebar {
        width:240px; min-height:100vh; flex-shrink:0;
        background:white; border-right:2px solid var(--border-color);
        display:flex; flex-direction:column;
        position:sticky; top:0; height:100vh; overflow-y:auto;
    }

    .admin-sidebar-logo {
        padding:1.25rem 1.25rem 1rem;
        border-bottom:2px solid var(--border-color);
    }

    .admin-nav { padding:.75rem .75rem 1.5rem; display:flex; flex-direction:column; flex:1; }

    .admin-nav-section {
        font-size:.65rem; font-weight:800; color:var(--text-muted);
        text-transform:uppercase; letter-spacing:1.5px;
        padding:.75rem .5rem .35rem; margin-top:.25rem;
    }

    .admin-nav-link {
        display:flex; align-items:center; gap:.6rem;
        padding:.55rem .75rem; border-radius:var(--radius-sm);
        color:var(--text-dark); font-weight:600; font-size:.85rem;
        text-decoration:none; transition:all .2s; margin-bottom:.1rem;
    }
    .admin-nav-link:hover { background:var(--green-mint); color:var(--green-dark); }
    .admin-nav-link.active { background:var(--green-primary); color:white; }
    .admin-nav-icon { font-size:1rem; width:20px; text-align:center; }

    /* ── Main content ─────────────────────────────────────── */
    .admin-main { flex:1; min-width:0; display:flex; flex-direction:column; }

    .admin-topbar {
        background:white; border-bottom:2px solid var(--border-color);
        padding:.75rem 1.5rem; display:flex; align-items:center;
        justify-content:space-between; gap:1rem; position:sticky; top:0; z-index:50;
    }
    .admin-topbar-title { font-size:1.1rem; font-weight:900; color:var(--green-dark); }
    .admin-topbar-user  { font-size:.8rem; color:var(--text-muted); }

    .admin-content { padding:1.5rem; flex:1; }

    /* ── Stat cards ───────────────────────────────────────── */
    .stat-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:1rem; margin-bottom:1.5rem; }
    .stat-card {
        background:white; border-radius:var(--radius-md);
        padding:1.25rem; box-shadow:var(--shadow-sm);
        border-top:4px solid var(--green-primary); text-align:center;
        text-decoration:none; transition:transform var(--transition);
    }
    .stat-card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
    .stat-card .num { font-size:2.5rem; font-weight:900; color:var(--green-primary); line-height:1; }
    .stat-card .lbl { font-size:.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:.5px; margin-top:.35rem; }

    /* ── Tables ───────────────────────────────────────────── */
    .admin-table-wrap { background:white; border-radius:var(--radius-lg); box-shadow:var(--shadow-sm); overflow:hidden; }
    .admin-table { width:100%; border-collapse:collapse; }
    .admin-table thead { background:var(--green-primary); color:white; }
    .admin-table th { padding:.75rem 1rem; text-align:left; font-size:.75rem; text-transform:uppercase; letter-spacing:.5px; font-weight:700; }
    .admin-table td { padding:.75rem 1rem; border-bottom:1px solid var(--border-color); font-size:.875rem; vertical-align:middle; }
    .admin-table tr:last-child td { border-bottom:none; }
    .admin-table tr:hover td { background:var(--green-mint); }

    /* ── Badges ───────────────────────────────────────────── */
    .badge { display:inline-block; padding:.2rem .65rem; border-radius:12px; font-size:.72rem; font-weight:700; }
    .badge-success { background:#d4edda; color:#155724; }
    .badge-danger  { background:#f8d7da; color:#721c24; }
    .badge-warning { background:#fff3cd; color:#856404; }
    .badge-info    { background:#d1ecf1; color:#0c5460; }
    .badge-admin   { background:var(--yellow-light); color:var(--yellow-dark); }

    /* ── Page header ──────────────────────────────────────── */
    .page-header {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;
    }
    .page-header h1 { font-size:1.4rem; font-weight:900; color:var(--green-dark); }

    /* ── Forms ────────────────────────────────────────────── */
    .admin-form-card { background:white; border-radius:var(--radius-lg); padding:2rem; box-shadow:var(--shadow-sm); max-width:700px; }

    /* ── Responsive ───────────────────────────────────────── */
    @media(max-width:768px) {
        .admin-sidebar { display:none; }
        .admin-content { padding:1rem; }
    }
    </style>
    {% block stylesheets %}{% endblock %}
</head>
<body>
<div class=\"admin-wrapper\">

    {# Sidebar #}
    {% include 'admin/_sidebar.html.twig' %}

    {# Main #}
    <div class=\"admin-main\">

        {# Topbar #}
        <div class=\"admin-topbar\">
            <div class=\"admin-topbar-title\">{% block page_title %}Administration{% endblock %}</div>
            <div class=\"admin-topbar-user\">
                👤 {{ app.user.fullName }} &nbsp;|&nbsp;
                <a href=\"{{ path('app_home') }}\" style=\"color:var(--green-primary);\">← Site</a>
            </div>
        </div>

        {# Flash messages #}
        {% for msg in app.flashes('success') %}
            <div style=\"background:#d4edda;color:#155724;padding:.75rem 1.5rem;border-bottom:2px solid #c3e6cb;font-weight:600;\">✅ {{ msg }}</div>
        {% endfor %}
        {% for msg in app.flashes('error') %}
            <div style=\"background:#f8d7da;color:#721c24;padding:.75rem 1.5rem;border-bottom:2px solid #f5c6cb;font-weight:600;\">⚠️ {{ msg }}</div>
        {% endfor %}

        {# Content #}
        <div class=\"admin-content\">
            {% block body %}{% endblock %}
        </div>
    </div>

</div>
{% block javascripts %}{% endblock %}
</body>
</html>
", "admin/base_admin.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\base_admin.html.twig");
    }
}
