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

/* admin/users/index.html.twig */
class __TwigTemplate_2b3137e4fde0edabf0d303622a5d6709 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'page_title' => [$this, 'block_page_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "admin/base_admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/users/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/users/index.html.twig"));

        $this->parent = $this->load("admin/base_admin.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 2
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

        yield "Utilisateurs";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 3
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

        yield "👥 Comptes utilisateurs";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"page-header\">
    <h1>👥 Gestion des utilisateurs</h1>
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_user_new");
        yield "\" class=\"btn btn-primary\">+ Nouvel utilisateur</a>
</div>

<div class=\"admin-table-wrap fade-in-up\">
    <table class=\"admin-table\">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Inscrit le</th>
                <th>Statut</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 25
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 25, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
            // line 26
            yield "        <tr>
            <td style=\"color:var(--text-muted);font-size:.8rem;\">";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 27), "html", null, true);
            yield "</td>
            <td><strong>";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "fullName", [], "any", false, false, false, 28), "html", null, true);
            yield "</strong></td>
            <td style=\"font-size:.85rem;\">";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "email", [], "any", false, false, false, 29), "html", null, true);
            yield "</td>
            <td>
                <span class=\"badge ";
            // line 31
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isAdmin", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "badge-admin";
            } else {
                yield "badge-info";
            }
            yield "\">
                    ";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["user"], "role", [], "any", false, false, false, 32), "libelle", [], "any", false, false, false, 32), "html", null, true);
            yield "
                </span>
            </td>
            <td style=\"font-size:.8rem;color:var(--text-muted);\">
                ";
            // line 36
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "createdAt", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "createdAt", [], "any", false, false, false, 36), "d/m/Y"), "html", null, true)) : ("–"));
            yield "
            </td>
            <td>
                <span class=\"badge ";
            // line 39
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isEstActif", [], "any", false, false, false, 39)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "badge-success";
            } else {
                yield "badge-danger";
            }
            yield "\">
                    ";
            // line 40
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isEstActif", [], "any", false, false, false, 40)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✅ Actif") : ("⛔ Inactif"));
            yield "
                </span>
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <a href=\"";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_user_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 44)]), "html", null, true);
            yield "\"
                   style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;margin-right:.75rem;\">
                    ✏️ Modifier
                </a>
                <form method=\"post\" action=\"";
            // line 48
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_user_toggle", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 48)]), "html", null, true);
            yield "\"
                      style=\"display:inline;\">
                    <button type=\"submit\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:";
            // line 51
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isEstActif", [], "any", false, false, false, 51)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("#e07b00") : ("#4a9b52"));
            yield ";\">
                        ";
            // line 52
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isEstActif", [], "any", false, false, false, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("⏸ Désactiver") : ("▶ Activer"));
            yield "
                    </button>
                </form>
                ";
            // line 55
            if (($context["user"] != CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 55, $this->source); })()), "user", [], "any", false, false, false, 55))) {
                // line 56
                yield "                <form method=\"post\" action=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_user_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["user"], "id", [], "any", false, false, false, 56)]), "html", null, true);
                yield "\"
                      style=\"display:inline;\"
                      onsubmit=\"return confirm('Supprimer définitivement cet utilisateur ?');\">
                    <button type=\"submit\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;margin-left:.5rem;\">
                        🗑
                    </button>
                </form>
                ";
            }
            // line 65
            yield "            </td>
        </tr>
        ";
            $context['_iterated'] = true;
        }
        // line 67
        if (!$context['_iterated']) {
            // line 68
            yield "        <tr>
            <td colspan=\"7\" style=\"text-align:center;padding:2.5rem;color:var(--text-muted);\">
                Aucun utilisateur trouvé.
            </td>
        </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['user'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 74
        yield "        </tbody>
    </table>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/users/index.html.twig";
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
        return array (  262 => 74,  251 => 68,  249 => 67,  243 => 65,  230 => 56,  228 => 55,  222 => 52,  218 => 51,  212 => 48,  205 => 44,  198 => 40,  190 => 39,  184 => 36,  177 => 32,  169 => 31,  164 => 29,  160 => 28,  156 => 27,  153 => 26,  148 => 25,  128 => 8,  124 => 6,  111 => 5,  88 => 3,  65 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}
{% block title %}Utilisateurs{% endblock %}
{% block page_title %}👥 Comptes utilisateurs{% endblock %}

{% block body %}
<div class=\"page-header\">
    <h1>👥 Gestion des utilisateurs</h1>
    <a href=\"{{ path('app_admin_user_new') }}\" class=\"btn btn-primary\">+ Nouvel utilisateur</a>
</div>

<div class=\"admin-table-wrap fade-in-up\">
    <table class=\"admin-table\">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Inscrit le</th>
                <th>Statut</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody>
        {% for user in users %}
        <tr>
            <td style=\"color:var(--text-muted);font-size:.8rem;\">{{ user.id }}</td>
            <td><strong>{{ user.fullName }}</strong></td>
            <td style=\"font-size:.85rem;\">{{ user.email }}</td>
            <td>
                <span class=\"badge {% if user.isAdmin %}badge-admin{% else %}badge-info{% endif %}\">
                    {{ user.role.libelle }}
                </span>
            </td>
            <td style=\"font-size:.8rem;color:var(--text-muted);\">
                {{ user.createdAt ? user.createdAt|date('d/m/Y') : '–' }}
            </td>
            <td>
                <span class=\"badge {% if user.isEstActif %}badge-success{% else %}badge-danger{% endif %}\">
                    {{ user.isEstActif ? '✅ Actif' : '⛔ Inactif' }}
                </span>
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <a href=\"{{ path('app_admin_user_edit', {id: user.id}) }}\"
                   style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;margin-right:.75rem;\">
                    ✏️ Modifier
                </a>
                <form method=\"post\" action=\"{{ path('app_admin_user_toggle', {id: user.id}) }}\"
                      style=\"display:inline;\">
                    <button type=\"submit\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:{{ user.isEstActif ? '#e07b00' : '#4a9b52' }};\">
                        {{ user.isEstActif ? '⏸ Désactiver' : '▶ Activer' }}
                    </button>
                </form>
                {% if user != app.user %}
                <form method=\"post\" action=\"{{ path('app_admin_user_delete', {id: user.id}) }}\"
                      style=\"display:inline;\"
                      onsubmit=\"return confirm('Supprimer définitivement cet utilisateur ?');\">
                    <button type=\"submit\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;margin-left:.5rem;\">
                        🗑
                    </button>
                </form>
                {% endif %}
            </td>
        </tr>
        {% else %}
        <tr>
            <td colspan=\"7\" style=\"text-align:center;padding:2.5rem;color:var(--text-muted);\">
                Aucun utilisateur trouvé.
            </td>
        </tr>
        {% endfor %}
        </tbody>
    </table>
</div>
{% endblock %}
", "admin/users/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\users\\index.html.twig");
    }
}
