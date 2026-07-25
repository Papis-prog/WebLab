<?php
// ============================================================
// WEB LAB - Partie jQuery : 5 thèmes
// Version avec includes du header et menu
// ============================================================

$themes = [
    'selecteurs' => 'Les sélecteurs jQuery',
    'evenements' => 'Les événements',
    'effets'     => 'Effets et animations',
    'dom'        => 'Manipulation du DOM',
    'ajax'       => 'AJAX avec jQuery'
];

$theme = isset($_GET['theme']) && array_key_exists($_GET['theme'], $themes)
    ? $_GET['theme']
    : 'selecteurs';

// Définir le titre personnalisé pour cette page
$page_title = 'Cours jQuery : ' . htmlspecialchars($themes[$theme]) . ' | WebLab';
$meta_description = "Apprenez jQuery avec WebLab : sélecteurs, événements, effets, manipulation du DOM et AJAX. Cours pratique avec exemples de code interactifs.";
$meta_robots = "index, follow";
// Canonical fixe (sans ?theme=) : les 5 onglets sont des variantes du même contenu,
// on consolide donc le référencement sur une seule URL propre.
$canonical_url = "https://www.weblab-formation.sn/jquery.php";

// Définir le CSS supplémentaire pour le layout jQuery
$extra_css = '<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
/* ============================================================
   COMPLEMENTS - uniquement ce qui n\'existe pas dans le style.css
   du groupe (icône menu, sous-menu à gauche, cartes de démo jQuery)
   ============================================================ */
* { box-sizing: border-box; }
/* Layout flexbox pour le menu latéral */
.layout {
    display: flex;
    min-height: 80vh;
}
/* Navigation latérale collapsible jQuery */
nav.jquery-nav {
    width: 220px;
    background: #0066cc;
    padding: 20px 0;
    overflow: hidden;
    transition: width 0.3s ease, padding 0.3s ease;
    white-space: nowrap;
}
nav.jquery-nav.collapsed {
    width: 0;
    padding: 20px 0;
}
nav.jquery-nav a {
    display: block;
    padding: 12px 20px;
    color: #fff;
    text-decoration: none;
    border-left: 4px solid transparent;
}
nav.jquery-nav a:hover {
    background: #004080;
}
nav.jquery-nav a.active {
    background: #003366;
    border-left: 4px solid #ffcc00;
    font-weight: bold;
}
/* Contenu principal adapté */
main {
    flex: 1;
    width: auto;
    margin: 0;
    background: transparent;
    padding: 30px;
    box-shadow: none;
    border-radius: 0;
}
.card {
    background: #fff;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 0 10px gray;
    margin-bottom: 20px;
}
.card h2 { margin-top: 0; color: #003366; }
pre {
    background: #2d2d2d;
    color: #f5f5f5;
    padding: 15px;
    border-radius: 6px;
    overflow-x: auto;
    font-size: 14px;
}
.resultat-box {
    border: 2px dashed #0066cc;
    padding: 20px;
    border-radius: 6px;
    background: #fafbff;
    margin-top: 10px;
}
.card button {
    background: #0066cc;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    margin: 3px;
}
.card button:hover { background: #003366; }
</style>';
?>
<?php include 'header.php'; ?>

<?php include 'menu.php'; ?>

<div class="layout">

    <!-- MENU A GAUCHE -->
    <nav class="jquery-nav">
        <?php foreach ($themes as $key => $label): ?>
            <a href="?theme=<?php echo $key; ?>"
               class="<?php echo $theme === $key ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($label); ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- CONTENU -->
    <main>
        <h1>Cours jQuery : <?php echo htmlspecialchars($themes[$theme]); ?></h1>
        <?php if ($theme === 'selecteurs'): ?>

            <div class="card">
                <h2>1. Les sélecteurs jQuery</h2>
                <p>Les sélecteurs permettent de cibler un ou plusieurs éléments HTML afin de les manipuler.
                On peut sélectionner par balise, par classe, par id ou par attribut.</p>
                <pre>$("p")        // toutes les balises &lt;p&gt;
$(".exemple")  // tous les éléments de classe "exemple"
$("#titre")    // l'élément avec l'id "titre"</pre>
            </div>

            <div class="card">
                <h3>Exemple</h3>
                <button id="btnSelecteur">Changer la couleur des paragraphes</button>
                <div class="resultat-box">
                    <p class="demo-p">Premier paragraphe</p>
                    <p class="demo-p">Deuxième paragraphe</p>
                    <p id="demo-unique">Paragraphe avec un id unique</p>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnSelecteur").click(function () {
                        $(".demo-p").css("color", "red");
                        $("#demo-unique").css("color", "blue").css("font-weight", "bold");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 1 -->
            <div class="card">
                <h3>Exemple 2 : Sélection par attribut (<code>[attribut]</code>)</h3>
                <button id="btnSelAttr">Cibler les liens externes (target="_blank")</button>
                <div class="resultat-box">
                    <a href="#" style="margin-right:15px;">Lien normal</a>
                    <a href="#" target="_blank" style="margin-right:15px;">Lien externe 1</a>
                    <a href="#" target="_blank">Lien externe 2</a>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnSelAttr").click(function () {
                        $("a[target='_blank']").css({"color": "orange", "font-weight": "bold"});
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 2 -->
            <div class="card">
                <h3>Exemple 3 : Sélection par position (<code>:first</code> et <code>:last</code>)</h3>
                <button id="btnSelPos">Cibler le premier et le dernier élément</button>
                <div class="resultat-box">
                    <ul>
                        <li class="li-pos">Élément numéro 1</li>
                        <li class="li-pos">Élément numéro 2</li>
                        <li class="li-pos">Élément numéro 3</li>
                    </ul>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnSelPos").click(function () {
                        $(".li-pos:first").css("background", "#ffdddd");
                        $(".li-pos:last").css("background", "#ddffdd");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 3 -->
            <div class="card">
                <h3>Exemple 4 : Sélection des éléments pairs et impairs (<code>:even</code> / <code>:odd</code>)</h3>
                <button id="btnSelZebre">Appliquer un style zébré sur les lignes</button>
                <div class="resultat-box">
                    <table border="1" style="width:100%; border-collapse: collapse; text-align:center;">
                        <tr class="tr-zebre"><td>Ligne 1 (Index 0 - Pair)</td></tr>
                        <tr class="tr-zebre"><td>Ligne 2 (Index 1 - Impair)</td></tr>
                        <tr class="tr-zebre"><td>Ligne 3 (Index 2 - Pair)</td></tr>
                        <tr class="tr-zebre"><td>Ligne 4 (Index 3 - Impair)</td></tr>
                    </table>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnSelZebre").click(function () {
                        $(".tr-zebre:even").css("background", "#f2f2f2");
                        $(".tr-zebre:odd").css("background", "#e6f7ff");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 4 -->
            <div class="card">
                <h3>Exemple 5 : Sélection par contenu textuel (<code>:contains()</code>)</h3>
                <button id="btnSelTexte">Cibler la boîte contenant le mot "Important"</button>
                <div class="resultat-box">
                    <div class="box-text">Ceci est un message classique.</div>
                    <div class="box-text">Ceci est un message Important !</div>
                    <div class="box-text">Fin de la zone de notification.</div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnSelTexte").click(function () {
                        $(".box-text:contains('Important')").css({"border": "2px solid red", "color": "red"});
                    });
                });
                </script>
            </div>

        <?php elseif ($theme === 'evenements'): ?>

            <div class="card">
                <h2>2. Les événements</h2>
                <p>Les événements permettent de réagir aux actions de l'utilisateur : clic, survol,
                soumission de formulaire, etc.</p>
                <pre>$("#bouton").click(function(){
    // action au clic
});

$("#zone").hover(function(){
    // action au survol
});</pre>
            </div>

            <div class="card">
                <h3>Exemple</h3>
                <button id="btnEvent">Cliquez-moi</button>
                <div id="zoneHover" class="resultat-box">Survolez cette zone</div>
                <p id="messageEvent"></p>
                <script>
                $(document).ready(function () {
                    $("#btnEvent").click(function () {
                        $("#messageEvent").text("Vous avez cliqué sur le bouton !");
                    });
                    $("#zoneHover").hover(
                        function () { $(this).css("background", "#ffe08a"); },
                        function () { $(this).css("background", "#fafbff"); }
                    );
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 1 -->
            <div class="card">
                <h3>Exemple 2 : Double-clic (<code>dblclick</code>)</h3>
                <div id="boxDblClick" class="resultat-box" style="cursor:pointer; user-select:none;">
                    Double-cliquez ici pour changer la couleur de fond.
                </div>
                <script>
                $(document).ready(function () {
                    $("#boxDblClick").dblclick(function () {
                        $(this).css("background", "#99ccff");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 2 -->
            <div class="card">
                <h3>Exemple 3 : Focus et Perte de focus (<code>focus</code> / <code>blur</code>)</h3>
                <div class="resultat-box">
                    <input type="text" id="inputState" placeholder="Cliquez à l'intérieur du champ...">
                    <span id="txtState" style="margin-left: 10px;"></span>
                </div>
                <script>
                $(document).ready(function () {
                    $("#inputState").focus(function () {
                        $(this).css("border-color", "green");
                        $("#txtState").text("Champ sélectionné").css("color", "green");
                    }).blur(function () {
                        $(this).css("border-color", "#999");
                        $("#txtState").text("Focus perdu").css("color", "gray");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 3 -->
            <div class="card">
                <h3>Exemple 4 : Touche relâchée au clavier (<code>keyup</code>)</h3>
                <div class="resultat-box">
                    <input type="text" id="inputClavier" placeholder="Tapez du texte...">
                    <p>Texte saisi en direct : <span id="AffichageClavier" style="font-weight:bold;"></span></p>
                </div>
                <script>
                $(document).ready(function () {
                    $("#inputClavier").keyup(function () {
                        var valeur = $(this).val();
                        $("#AffichageClavier").text(valeur);
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 4 -->
            <div class="card">
                <h3>Exemple 5 : Changement d'option (<code>change</code>)</h3>
                <div class="resultat-box">
                    <select id="selectCouleurMenu" style="padding: 5px;">
                        <option value="#fafbff">Par défaut</option>
                        <option value="#ffcccc">Fond Rouge</option>
                        <option value="#ccffcc">Fond Vert</option>
                    </select>
                </div>
                <script>
                $(document).ready(function () {
                    $("#selectCouleurMenu").change(function () {
                        var c = $(this).val();
                        $(this).parent(".resultat-box").css("background", c);
                    });
                });
                </script>
            </div>

        <?php elseif ($theme === 'effets'): ?>

            <div class="card">
                <h2>3. Effets et animations</h2>
                <p>jQuery propose des méthodes prêtes à l'emploi pour animer les éléments : apparition,
                disparition, glissement, animation personnalisée.</p>
                <pre>$("#box").fadeOut();
$("#box").fadeIn();
$("#box").slideUp();
$("#box").slideDown();</pre>
            </div>

            <div class="card">
                <h3>Exemple</h3>
                <button id="btnFade">Fade Out / Fade In</button>
                <button id="btnSlide">Slide Up / Slide Down</button>
                <div class="resultat-box">
                    <div id="boxEffet" style="background:#ffcc00; padding:20px; margin-top:10px;">
                        Boîte animée
                    </div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnFade").click(function () {
                        $("#boxEffet").fadeToggle();
                    });
                    $("#btnSlide").click(function () {
                        $("#boxEffet").slideToggle();
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 1 -->
            <div class="card">
                <h3>Exemple 2 : Affichage / Masquage (<code>toggle</code>)</h3>
                <button id="btnToggleEffet">Basculer la visibilité</button>
                <div class="resultat-box">
                    <div id="boxToggleSimple" style="background:#00cc99; color:white; padding:15px;">
                        Bloc à masquer instantanément ou pas.
                    </div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnToggleEffet").click(function () {
                        $("#boxToggleSimple").toggle(400);
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 2 -->
            <div class="card">
                <h3>Exemple 3 : Opacité progressive (<code>fadeTo</code>)</h3>
                <button id="btnFadeToSemi">Opacité 30%</button>
                <button id="btnFadeToFull">Opacité 100%</button>
                <div class="resultat-box">
                    <div id="boxFadeToEx" style="background:#ff6666; color:white; padding:15px;">
                        Modifiez ma transparence.
                    </div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnFadeToSemi").click(function () {
                        $("#boxFadeToEx").fadeTo("slow", 0.3);
                    });
                    $("#btnFadeToFull").click(function () {
                        $("#boxFadeToEx").fadeTo("slow", 1);
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 3 -->
            <div class="card">
                <h3>Exemple 4 : Animation personnalisée (<code>animate</code>)</h3>
                <button id="btnAnimateEx">Déplacer et élargir</button>
                <div class="resultat-box" style="position: relative; height: 80px;">
                    <div id="boxAnime" style="background:#6666ff; width:50px; height:50px; position:absolute; left:0;"></div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnAnimateEx").click(function () {
                        $("#boxAnime").animate({left: '150px', width: '100px'}, 500).animate({left: '0px', width: '50px'}, 500);
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 4 -->
            <div class="card">
                <h3>Exemple 5 : Enchaînement de fonctions (Chaining)</h3>
                <button id="btnChain">Lancer la chaîne d'effets</button>
                <div class="resultat-box">
                    <div id="boxChainEx" style="background:#cc66ff; color:white; padding:15px; width:150px; text-align:center;">
                        Multitâche !
                    </div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnChain").click(function () {
                        $("#boxChainEx").css("color", "black").slideUp(400).slideDown(400).delay(200).fadeOut(300).fadeIn(300);
                    });
                });
                </script>
            </div>

        <?php elseif ($theme === 'dom'): ?>

            <div class="card">
                <h2>4. Manipulation du DOM</h2>
                <p>jQuery permet de modifier le contenu, le style ou la structure d'une page directement
                depuis le navigateur, sans recharger la page.</p>
                <pre>$("#texte").html("Nouveau contenu");
$("#liste").append("&lt;li&gt;Nouvel élément&lt;/li&gt;");
$("#element").addClass("ma-classe");</pre>
            </div>

            <div class="card">
                <h3>Exemple</h3>
                <button id="btnHtml">Changer le texte</button>
                <button id="btnAppend">Ajouter un élément à la liste</button>
                <div class="resultat-box">
                    <p id="texteDom">Texte original</p>
                    <ul id="listeDom">
                        <li>Élément 1</li>
                    </ul>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnHtml").click(function () {
                        $("#texteDom").html("<strong>Texte modifié par jQuery !</strong>");
                    });
                    $("#btnAppend").click(function () {
                        $("#listeDom").append("<li>Nouvel élément ajouté</li>");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 1 -->
            <div class="card">
                <h3>Exemple 2 : Insertion au début (<code>prepend</code>)</h3>
                <button id="btnPrepend">Insérer au début</button>
                <div class="resultat-box">
                    <ul id="listePrependEx">
                        <li>Ligne de base 1</li>
                        <li>Ligne de base 2</li>
                    </ul>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnPrepend").click(function () {
                        $("#listePrependEx").prepend("<li style='color:blue;'>Nouvelle ligne prioritaire</li>");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 2 -->
            <div class="card">
                <h3>Exemple 3 : Interrupteur de classes CSS (<code>toggleClass</code>)</h3>
                <style>
                    .highlight-box { background-color: #333 !important; color: #fff !important; padding: 25px !important; }
                </style>
                <button id="btnToggleClass">Basculer la classe de style</button>
                <div id="boxClassEx" class="resultat-box">
                    Cette boîte change d'aspect de façon réversible.
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnToggleClass").click(function () {
                        $("#boxClassEx").toggleClass("highlight-box");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 3 -->
            <div class="card">
                <h3>Exemple 4 : Nettoyer et supprimer (<code>empty</code> / <code>remove</code>)</h3>
                <button id="btnEmptyEx">Vider la zone</button>
                <button id="btnRemoveEx">Supprimer le bouton d'alerte</button>
                <div class="resultat-box">
                    <div id="conteneurAsupprimer" style="border: 1px solid red; padding: 10px;">
                        <p>Texte intérieur visible</p>
                        <button id="btnAlerteFixe" type="button">Alerte</button>
                    </div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnEmptyEx").click(function () {
                        $("#conteneurAsupprimer").empty();
                    });
                    $("#btnRemoveEx").click(function () {
                        $("#btnAlerteFixe").remove();
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 4 -->
            <div class="card">
                <h3>Exemple 5 : Modification d'attributs (<code>attr</code>)</h3>
                <button id="btnAttrEx">Changer la cible du lien externe</button>
                <div class="resultat-box">
                    <a id="lienDynamique" href="https://google.com" target="_blank">Visiter le site web actuel</a>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnAttrEx").click(function () {
                        $("#lienDynamique").attr("href", "https://wikipedia.org").text("Visiter Wikipédia");
                    });
                });
                </script>
            </div>

        <?php elseif ($theme === 'ajax'): ?>

            <div class="card">
                <h2>5. AJAX avec jQuery</h2>
                <p>AJAX permet de charger ou d'envoyer des données au serveur sans recharger la page.
                Très utile pour communiquer avec un script PHP en arrière-plan.</p>
                <pre>$.ajax({
    url: "ajax_data.php",
    method: "GET",
    success: function(reponse) {
        $("#resultatAjax").html(reponse);
    }
});</pre>
            </div>

            <div class="card">
                <h3>Exemple</h3>
                <button id="btnAjax">Charger les données (PHP)</button>
                <div id="resultatAjax" class="resultat-box">Le résultat s'affichera ici...</div>
                <script>
                $(document).ready(function () {
                    $("#btnAjax").click(function () {
                        $("#resultatAjax").html("Chargement...");
                        $.ajax({
                            url: "ajax_data.php",
                            method: "GET",
                            success: function (reponse) {
                                $("#resultatAjax").html(reponse);
                            },
                            error: function () {
                                $("#resultatAjax").html("Erreur lors du chargement.");
                            }
                        });
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 1 -->
            <div class="card">
                <h3>Exemple 2 : Chargement direct simplifié (<code>load</code>)</h3>
                <button id="btnLoadEx">Remplacer le bloc via .load()</button>
                <div id="resultatLoadEx" class="resultat-box">Contenu d'origine.</div>
                <script>
                $(document).ready(function () {
                    $("#btnLoadEx").click(function () {
                        $("#resultatLoadEx").load("ajax_data.php");
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 2 -->
            <div class="card">
                <h3>Exemple 3 : Requête GET globale (<code>$.get</code>)</h3>
                <button id="btnGetEx">Appeler en GET direct</button>
                <div id="resultatGetEx" class="resultat-box">En attente...</div>
                <script>
                $(document).ready(function () {
                    $("#btnGetEx").click(function () {
                        $.get("ajax_data.php", function (donnees) {
                            $("#resultatGetEx").html(donnees);
                        });
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 3 -->
            <div class="card">
                <h3>Exemple 4 : Transfert de paramètres de données</h3>
                <button id="btnParamsEx">Envoyer les paramètres utilisateur</button>
                <div id="resultatParamsEx" class="resultat-box">Réponse du serveur...</div>
                <script>
                $(document).ready(function () {
                    $("#btnParamsEx").click(function () {
                        $.ajax({
                            url: "ajax_data.php",
                            method: "GET",
                            data: { grade: "administrateur", session: "active" },
                            success: function (reponse) {
                                $("#resultatParamsEx").html(reponse + "<br><strong>Données transmises avec succès.</strong>");
                            }
                        });
                    });
                });
                </script>
            </div>

            <!-- EXEMPLE SUPPLEMÉNTAIRE 4 -->
            <div class="card">
                <h3>Exemple 5 : Soumission simulée en méthode POST</h3>
                <div class="resultat-box">
                    <input type="text" id="champPseudo" placeholder="Saisir votre pseudo..." style="margin-bottom: 8px; width: 250px;">
                    <button id="btnPostEx" style="margin: 0;">Soumettre en POST</button>
                    <div id="resultatPostEx" style="margin-top: 10px; color: green;"></div>
                </div>
                <script>
                $(document).ready(function () {
                    $("#btnPostEx").click(function () {
                        var valPseudo = $("#champPseudo").val();
                        if(valPseudo == "") {
                            alert("Veuillez remplir le champ pseudo.");
                            return;
                        }
                        $.ajax({
                            url: "ajax_data.php",
                            method: "POST",
                            data: { user: valPseudo },
                            success: function (reponse) {
                                $("#resultatPostEx").html("Soumission OK. Donnée reçue : " + valPseudo);
                            }
                        });
                    });
                });
                </script>
            </div>

        <?php endif; ?>
    </main>
</div>

<script>
$(document).ready(function () {
    // Ajouter un bouton hamburger pour toggler le menu latéral jQuery
    $('div.layout').before('<button id="menuToggle" style="margin: 10px; background:#0066cc; color:white; border:none; padding:8px 12px; cursor:pointer; border-radius:4px;">☰ Thèmes</button>');
    $('#menuToggle').click(function () {
        $('nav.jquery-nav').toggleClass("collapsed");
    });
});
</script>

<?php include("footer.php"); ?>