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

/* admin/diagnostic/index.html.twig */
class __TwigTemplate_87ea3d0b90ba2afdac67a626a6748097 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/diagnostic/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/diagnostic/index.html.twig"));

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

        yield "Diagnostic & Points";
        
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

        yield "🔬 Diagnostic & Configuration des points";
        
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
        yield "
";
        // line 8
        yield "<div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:.75rem;\">
    <h2 style=\"font-size:1.1rem;font-weight:900;color:var(--green-dark);\">📊 Paliers de résultats (niveaux de stress)</h2>
    <a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_resultat_new");
        yield "\" class=\"btn btn-primary\">+ Nouveau palier</a>
</div>

<div class=\"admin-table-wrap fade-in-up\" style=\"margin-bottom:2rem;\">
    <table class=\"admin-table\">
        <thead>
            <tr>
                <th>Niveau</th>
                <th>Libellé</th>
                <th>Plage de score</th>
                <th>Couleur</th>
                <th>Aperçu conseil</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 26
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["resultats"]) || array_key_exists("resultats", $context) ? $context["resultats"] : (function () { throw new RuntimeError('Variable "resultats" does not exist.', 26, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["r"]) {
            // line 27
            yield "        <tr>
            <td><span class=\"badge\" style=\"background:";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "couleur", [], "any", false, false, false, 28), "html", null, true);
            yield "20;color:";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "couleur", [], "any", false, false, false, 28), "html", null, true);
            yield ";border:1px solid ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "couleur", [], "any", false, false, false, 28), "html", null, true);
            yield ";\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "stresseLevel", [], "any", false, false, false, 28), "html", null, true);
            yield "</span></td>
            <td><strong>";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "stresseLibelle", [], "any", false, false, false, 29), "html", null, true);
            yield "</strong></td>
            <td>
                <span style=\"font-weight:700;color:var(--green-primary);\">";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "scoreMin", [], "any", false, false, false, 31), "html", null, true);
            yield "</span>
                <span style=\"color:var(--text-muted);\">–</span>
                <span style=\"font-weight:700;color:var(--green-primary);\">";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "scoreMax", [], "any", false, false, false, 33), "html", null, true);
            yield "</span>
            </td>
            <td>
                <div style=\"display:flex;align-items:center;gap:.5rem;\">
                    <div style=\"width:24px;height:24px;border-radius:50%;background:";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "couleur", [], "any", false, false, false, 37), "html", null, true);
            yield ";\"></div>
                    <span style=\"font-size:.75rem;color:var(--text-muted);\">";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["r"], "couleur", [], "any", false, false, false, 38), "html", null, true);
            yield "</span>
                </div>
            </td>
            <td style=\"font-size:.8rem;color:var(--text-muted);max-width:250px;\">
                ";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["r"], "commentaire", [], "any", false, false, false, 42), 0, 80), "html", null, true);
            yield "…
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <a href=\"";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_resultat_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 45)]), "html", null, true);
            yield "\"
                   style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;margin-right:.75rem;\">
                    ✏️ Modifier
                </a>
                <form method=\"post\" action=\"";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_resultat_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["r"], "id", [], "any", false, false, false, 49)]), "html", null, true);
            yield "\"
                      style=\"display:inline;\"
                      onsubmit=\"return confirm('Supprimer ce palier ? Les bilans associés perdront leur résultat.');\">
                    <button type=\"submit\" style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;\">🗑</button>
                </form>
            </td>
        </tr>
        ";
            $context['_iterated'] = true;
        }
        // line 56
        if (!$context['_iterated']) {
            // line 57
            yield "        <tr><td colspan=\"6\" style=\"text-align:center;padding:2rem;color:var(--text-muted);\">Aucun palier défini.</td></tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['r'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 59
        yield "        </tbody>
    </table>
</div>

";
        // line 64
        yield "<div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:.75rem;\">
    <h2 style=\"font-size:1.1rem;font-weight:900;color:var(--green-dark);\">⚡ Événements stressants de référence</h2>
    <button class=\"btn btn-yellow\" onclick=\"document.getElementById('addEventForm').style.display='block'\">+ Ajouter un événement</button>
</div>

<div style=\"background:var(--yellow-light);border-radius:var(--radius-sm);padding:.75rem 1rem;margin-bottom:1rem;font-size:.85rem;color:var(--yellow-dark);\">
    ⚠️ Ces événements sont utilisés dans le questionnaire bilan. Toute modification sera immédiatement prise en compte pour les nouveaux bilans.
</div>

<div class=\"admin-table-wrap fade-in-up\">
    <table class=\"admin-table\" id=\"eventsTable\">
        <thead>
            <tr>
                <th>#</th>
                <th>Libellé</th>
                <th>Description</th>
                <th>Points stress</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody id=\"eventsBody\">
        ";
        // line 85
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["evenements"]) || array_key_exists("evenements", $context) ? $context["evenements"] : (function () { throw new RuntimeError('Variable "evenements" does not exist.', 85, $this->source); })()));
        foreach ($context['_seq'] as $context["id"] => $context["e"]) {
            // line 86
            yield "        <tr data-id=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield "\">
            <td style=\"color:var(--text-muted);font-size:.8rem;\">";
            // line 87
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield "</td>
            <td><strong class=\"ev-libelle\">";
            // line 88
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "libelle", [], "any", false, false, false, 88), "html", null, true);
            yield "</strong></td>
            <td style=\"font-size:.8rem;color:var(--text-muted);\" class=\"ev-desc\">";
            // line 89
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["e"], "description", [], "any", true, true, false, 89) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["e"], "description", [], "any", false, false, false, 89)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "description", [], "any", false, false, false, 89), "html", null, true)) : ("–"));
            yield "</td>
            <td>
                <span class=\"badge badge-danger ev-points\">+";
            // line 91
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "points", [], "any", false, false, false, 91), "html", null, true);
            yield " pts</span>
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <button onclick=\"editEvent(";
            // line 94
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield ", '";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "libelle", [], "any", false, false, false, 94), "js"), "html", null, true);
            yield "', '";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((((CoreExtension::getAttribute($this->env, $this->source, $context["e"], "description", [], "any", true, true, false, 94) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["e"], "description", [], "any", false, false, false, 94)))) ? (CoreExtension::getAttribute($this->env, $this->source, $context["e"], "description", [], "any", false, false, false, 94)) : ("")), "js"), "html", null, true);
            yield "', ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "points", [], "any", false, false, false, 94), "html", null, true);
            yield ")\"
                        style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:var(--green-primary);margin-right:.5rem;\">
                    ✏️ Modifier
                </button>
                <button onclick=\"deleteEvent(";
            // line 98
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield ")\"
                        style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;\">
                    🗑 Supprimer
                </button>
            </td>
        </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['id'], $context['e'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 105
        yield "        </tbody>
    </table>
</div>

";
        // line 110
        yield "<div id=\"addEventForm\" style=\"display:none;background:white;border-radius:var(--radius-lg);padding:1.5rem;box-shadow:var(--shadow-md);margin-top:1rem;\" class=\"fade-in-up\">
    <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\" id=\"eventFormTitle\">➕ Ajouter un événement</h3>
    <input type=\"hidden\" id=\"editingId\" value=\"\">
    <div style=\"display:grid;grid-template-columns:2fr 1fr;gap:1rem;margin-bottom:1rem;\">
        <div class=\"form-group\">
            <label class=\"form-label\">Libellé *</label>
            <input type=\"text\" id=\"evLibelle\" class=\"form-control\" placeholder=\"ex: Perte d'emploi\">
        </div>
        <div class=\"form-group\">
            <label class=\"form-label\">Points de stress *</label>
            <input type=\"number\" id=\"evPoints\" class=\"form-control\" min=\"0\" max=\"100\" value=\"10\">
        </div>
    </div>
    <div class=\"form-group\" style=\"margin-bottom:1rem;\">
        <label class=\"form-label\">Description (optionnel)</label>
        <input type=\"text\" id=\"evDesc\" class=\"form-control\" placeholder=\"Description courte\">
    </div>
    <div style=\"display:flex;gap:.75rem;\">
        <button class=\"btn btn-primary\" onclick=\"saveEvent()\">💾 Sauvegarder</button>
        <button class=\"btn btn-outline\" onclick=\"document.getElementById('addEventForm').style.display='none'\">Annuler</button>
    </div>
</div>

";
        // line 133
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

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

        // line 134
        yield "<script>
let events = ";
        // line 135
        yield json_encode((isset($context["evenements"]) || array_key_exists("evenements", $context) ? $context["evenements"] : (function () { throw new RuntimeError('Variable "evenements" does not exist.', 135, $this->source); })()));
        yield ";

function saveAllEvents() {
    fetch('";
        // line 138
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_evenements_save");
        yield "', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ evenements: events })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) showToast('✅ ' + d.message);
        else showToast('⚠️ Erreur de sauvegarde', 'error');
    });
}

function showToast(msg, type = 'success') {
    const div = document.createElement('div');
    div.style.cssText = `position:fixed;top:1rem;right:1rem;z-index:9999;padding:.75rem 1.25rem;
        border-radius:8px;font-weight:700;font-size:.9rem;
        background:\${type === 'success' ? '#d4edda' : '#f8d7da'};
        color:\${type === 'success' ? '#155724' : '#721c24'};
        box-shadow:0 4px 20px rgba(0,0,0,.2);`;
    div.textContent = msg;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}

function editEvent(id, libelle, desc, points) {
    document.getElementById('editingId').value = id;
    document.getElementById('evLibelle').value = libelle;
    document.getElementById('evDesc').value = desc;
    document.getElementById('evPoints').value = points;
    document.getElementById('eventFormTitle').textContent = '✏️ Modifier l\\'événement';
    document.getElementById('addEventForm').style.display = 'block';
    document.getElementById('addEventForm').scrollIntoView({ behavior: 'smooth' });
}

function saveEvent() {
    const libelle = document.getElementById('evLibelle').value.trim();
    const points  = parseInt(document.getElementById('evPoints').value);
    const desc    = document.getElementById('evDesc').value.trim();
    const editId  = document.getElementById('editingId').value;

    if (!libelle || isNaN(points)) { alert('Libellé et points requis.'); return; }

    if (editId) {
        events[editId] = { libelle, points, description: desc };
        // Update row
        const row = document.querySelector(`tr[data-id=\"\${editId}\"]`);
        if (row) {
            row.querySelector('.ev-libelle').textContent = libelle;
            row.querySelector('.ev-desc').textContent = desc || '–';
            row.querySelector('.ev-points').textContent = `+\${points} pts`;
        }
    } else {
        // New event
        const newId = Math.max(0, ...Object.keys(events).map(Number)) + 1;
        events[newId] = { libelle, points, description: desc };
        const tbody = document.getElementById('eventsBody');
        tbody.insertAdjacentHTML('beforeend', `
            <tr data-id=\"\${newId}\">
                <td style=\"color:var(--text-muted);font-size:.8rem;\">\${newId}</td>
                <td><strong class=\"ev-libelle\">\${libelle}</strong></td>
                <td style=\"font-size:.8rem;color:var(--text-muted);\" class=\"ev-desc\">\${desc || '–'}</td>
                <td><span class=\"badge badge-danger ev-points\">+\${points} pts</span></td>
                <td style=\"text-align:right;white-space:nowrap;\">
                    <button onclick=\"editEvent(\${newId},'\${libelle}','\${desc}',\${points})\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:var(--green-primary);margin-right:.5rem;\">✏️ Modifier</button>
                    <button onclick=\"deleteEvent(\${newId})\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;\">🗑 Supprimer</button>
                </td>
            </tr>`);
    }

    document.getElementById('addEventForm').style.display = 'none';
    document.getElementById('editingId').value = '';
    document.getElementById('evLibelle').value = '';
    document.getElementById('evDesc').value = '';
    document.getElementById('evPoints').value = '10';
    document.getElementById('eventFormTitle').textContent = '➕ Ajouter un événement';

    saveAllEvents();
}

function deleteEvent(id) {
    if (!confirm('Supprimer cet événement ?')) return;
    delete events[id];
    document.querySelector(`tr[data-id=\"\${id}\"]`)?.remove();
    saveAllEvents();
}
</script>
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
        return "admin/diagnostic/index.html.twig";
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
        return array (  377 => 138,  371 => 135,  368 => 134,  345 => 133,  320 => 110,  314 => 105,  301 => 98,  288 => 94,  282 => 91,  277 => 89,  273 => 88,  269 => 87,  264 => 86,  260 => 85,  237 => 64,  231 => 59,  224 => 57,  222 => 56,  210 => 49,  203 => 45,  197 => 42,  190 => 38,  186 => 37,  179 => 33,  174 => 31,  169 => 29,  159 => 28,  156 => 27,  151 => 26,  132 => 10,  128 => 8,  125 => 6,  112 => 5,  89 => 3,  66 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}
{% block title %}Diagnostic & Points{% endblock %}
{% block page_title %}🔬 Diagnostic & Configuration des points{% endblock %}

{% block body %}

{# ── Paliers de résultats ─────────────────────────────────── #}
<div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:.75rem;\">
    <h2 style=\"font-size:1.1rem;font-weight:900;color:var(--green-dark);\">📊 Paliers de résultats (niveaux de stress)</h2>
    <a href=\"{{ path('app_admin_resultat_new') }}\" class=\"btn btn-primary\">+ Nouveau palier</a>
</div>

<div class=\"admin-table-wrap fade-in-up\" style=\"margin-bottom:2rem;\">
    <table class=\"admin-table\">
        <thead>
            <tr>
                <th>Niveau</th>
                <th>Libellé</th>
                <th>Plage de score</th>
                <th>Couleur</th>
                <th>Aperçu conseil</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody>
        {% for r in resultats %}
        <tr>
            <td><span class=\"badge\" style=\"background:{{ r.couleur }}20;color:{{ r.couleur }};border:1px solid {{ r.couleur }};\">{{ r.stresseLevel }}</span></td>
            <td><strong>{{ r.stresseLibelle }}</strong></td>
            <td>
                <span style=\"font-weight:700;color:var(--green-primary);\">{{ r.scoreMin }}</span>
                <span style=\"color:var(--text-muted);\">–</span>
                <span style=\"font-weight:700;color:var(--green-primary);\">{{ r.scoreMax }}</span>
            </td>
            <td>
                <div style=\"display:flex;align-items:center;gap:.5rem;\">
                    <div style=\"width:24px;height:24px;border-radius:50%;background:{{ r.couleur }};\"></div>
                    <span style=\"font-size:.75rem;color:var(--text-muted);\">{{ r.couleur }}</span>
                </div>
            </td>
            <td style=\"font-size:.8rem;color:var(--text-muted);max-width:250px;\">
                {{ r.commentaire|slice(0,80) }}…
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <a href=\"{{ path('app_admin_resultat_edit', {id: r.id}) }}\"
                   style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;margin-right:.75rem;\">
                    ✏️ Modifier
                </a>
                <form method=\"post\" action=\"{{ path('app_admin_resultat_delete', {id: r.id}) }}\"
                      style=\"display:inline;\"
                      onsubmit=\"return confirm('Supprimer ce palier ? Les bilans associés perdront leur résultat.');\">
                    <button type=\"submit\" style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;\">🗑</button>
                </form>
            </td>
        </tr>
        {% else %}
        <tr><td colspan=\"6\" style=\"text-align:center;padding:2rem;color:var(--text-muted);\">Aucun palier défini.</td></tr>
        {% endfor %}
        </tbody>
    </table>
</div>

{# ── Événements stressants de référence ───────────────────── #}
<div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:.75rem;\">
    <h2 style=\"font-size:1.1rem;font-weight:900;color:var(--green-dark);\">⚡ Événements stressants de référence</h2>
    <button class=\"btn btn-yellow\" onclick=\"document.getElementById('addEventForm').style.display='block'\">+ Ajouter un événement</button>
</div>

<div style=\"background:var(--yellow-light);border-radius:var(--radius-sm);padding:.75rem 1rem;margin-bottom:1rem;font-size:.85rem;color:var(--yellow-dark);\">
    ⚠️ Ces événements sont utilisés dans le questionnaire bilan. Toute modification sera immédiatement prise en compte pour les nouveaux bilans.
</div>

<div class=\"admin-table-wrap fade-in-up\">
    <table class=\"admin-table\" id=\"eventsTable\">
        <thead>
            <tr>
                <th>#</th>
                <th>Libellé</th>
                <th>Description</th>
                <th>Points stress</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody id=\"eventsBody\">
        {% for id, e in evenements %}
        <tr data-id=\"{{ id }}\">
            <td style=\"color:var(--text-muted);font-size:.8rem;\">{{ id }}</td>
            <td><strong class=\"ev-libelle\">{{ e.libelle }}</strong></td>
            <td style=\"font-size:.8rem;color:var(--text-muted);\" class=\"ev-desc\">{{ e.description ?? '–' }}</td>
            <td>
                <span class=\"badge badge-danger ev-points\">+{{ e.points }} pts</span>
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <button onclick=\"editEvent({{ id }}, '{{ e.libelle|e('js') }}', '{{ (e.description ?? '')|e('js') }}', {{ e.points }})\"
                        style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:var(--green-primary);margin-right:.5rem;\">
                    ✏️ Modifier
                </button>
                <button onclick=\"deleteEvent({{ id }})\"
                        style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;\">
                    🗑 Supprimer
                </button>
            </td>
        </tr>
        {% endfor %}
        </tbody>
    </table>
</div>

{# ── Formulaire ajout/édition événement ───────────────────── #}
<div id=\"addEventForm\" style=\"display:none;background:white;border-radius:var(--radius-lg);padding:1.5rem;box-shadow:var(--shadow-md);margin-top:1rem;\" class=\"fade-in-up\">
    <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\" id=\"eventFormTitle\">➕ Ajouter un événement</h3>
    <input type=\"hidden\" id=\"editingId\" value=\"\">
    <div style=\"display:grid;grid-template-columns:2fr 1fr;gap:1rem;margin-bottom:1rem;\">
        <div class=\"form-group\">
            <label class=\"form-label\">Libellé *</label>
            <input type=\"text\" id=\"evLibelle\" class=\"form-control\" placeholder=\"ex: Perte d'emploi\">
        </div>
        <div class=\"form-group\">
            <label class=\"form-label\">Points de stress *</label>
            <input type=\"number\" id=\"evPoints\" class=\"form-control\" min=\"0\" max=\"100\" value=\"10\">
        </div>
    </div>
    <div class=\"form-group\" style=\"margin-bottom:1rem;\">
        <label class=\"form-label\">Description (optionnel)</label>
        <input type=\"text\" id=\"evDesc\" class=\"form-control\" placeholder=\"Description courte\">
    </div>
    <div style=\"display:flex;gap:.75rem;\">
        <button class=\"btn btn-primary\" onclick=\"saveEvent()\">💾 Sauvegarder</button>
        <button class=\"btn btn-outline\" onclick=\"document.getElementById('addEventForm').style.display='none'\">Annuler</button>
    </div>
</div>

{% block javascripts %}
<script>
let events = {{ evenements|json_encode|raw }};

function saveAllEvents() {
    fetch('{{ path(\"app_admin_evenements_save\") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ evenements: events })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) showToast('✅ ' + d.message);
        else showToast('⚠️ Erreur de sauvegarde', 'error');
    });
}

function showToast(msg, type = 'success') {
    const div = document.createElement('div');
    div.style.cssText = `position:fixed;top:1rem;right:1rem;z-index:9999;padding:.75rem 1.25rem;
        border-radius:8px;font-weight:700;font-size:.9rem;
        background:\${type === 'success' ? '#d4edda' : '#f8d7da'};
        color:\${type === 'success' ? '#155724' : '#721c24'};
        box-shadow:0 4px 20px rgba(0,0,0,.2);`;
    div.textContent = msg;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}

function editEvent(id, libelle, desc, points) {
    document.getElementById('editingId').value = id;
    document.getElementById('evLibelle').value = libelle;
    document.getElementById('evDesc').value = desc;
    document.getElementById('evPoints').value = points;
    document.getElementById('eventFormTitle').textContent = '✏️ Modifier l\\'événement';
    document.getElementById('addEventForm').style.display = 'block';
    document.getElementById('addEventForm').scrollIntoView({ behavior: 'smooth' });
}

function saveEvent() {
    const libelle = document.getElementById('evLibelle').value.trim();
    const points  = parseInt(document.getElementById('evPoints').value);
    const desc    = document.getElementById('evDesc').value.trim();
    const editId  = document.getElementById('editingId').value;

    if (!libelle || isNaN(points)) { alert('Libellé et points requis.'); return; }

    if (editId) {
        events[editId] = { libelle, points, description: desc };
        // Update row
        const row = document.querySelector(`tr[data-id=\"\${editId}\"]`);
        if (row) {
            row.querySelector('.ev-libelle').textContent = libelle;
            row.querySelector('.ev-desc').textContent = desc || '–';
            row.querySelector('.ev-points').textContent = `+\${points} pts`;
        }
    } else {
        // New event
        const newId = Math.max(0, ...Object.keys(events).map(Number)) + 1;
        events[newId] = { libelle, points, description: desc };
        const tbody = document.getElementById('eventsBody');
        tbody.insertAdjacentHTML('beforeend', `
            <tr data-id=\"\${newId}\">
                <td style=\"color:var(--text-muted);font-size:.8rem;\">\${newId}</td>
                <td><strong class=\"ev-libelle\">\${libelle}</strong></td>
                <td style=\"font-size:.8rem;color:var(--text-muted);\" class=\"ev-desc\">\${desc || '–'}</td>
                <td><span class=\"badge badge-danger ev-points\">+\${points} pts</span></td>
                <td style=\"text-align:right;white-space:nowrap;\">
                    <button onclick=\"editEvent(\${newId},'\${libelle}','\${desc}',\${points})\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:var(--green-primary);margin-right:.5rem;\">✏️ Modifier</button>
                    <button onclick=\"deleteEvent(\${newId})\"
                            style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;\">🗑 Supprimer</button>
                </td>
            </tr>`);
    }

    document.getElementById('addEventForm').style.display = 'none';
    document.getElementById('editingId').value = '';
    document.getElementById('evLibelle').value = '';
    document.getElementById('evDesc').value = '';
    document.getElementById('evPoints').value = '10';
    document.getElementById('eventFormTitle').textContent = '➕ Ajouter un événement';

    saveAllEvents();
}

function deleteEvent(id) {
    if (!confirm('Supprimer cet événement ?')) return;
    delete events[id];
    document.querySelector(`tr[data-id=\"\${id}\"]`)?.remove();
    saveAllEvents();
}
</script>
{% endblock %}
{% endblock %}
", "admin/diagnostic/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\diagnostic\\index.html.twig");
    }
}
