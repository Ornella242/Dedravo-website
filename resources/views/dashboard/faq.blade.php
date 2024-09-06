@extends("app")

@section("content")
<style>
        .card-body {
        display: flex; /* Utiliser Flexbox pour aligner les éléments sur une ligne */
        align-items: center; /* Centrer verticalement les éléments */
    }

    .card-body i {
        margin-right: 10px; /* Ajouter un espace entre l'icône et le texte */
    }

    .card-body h3 {
        margin: 0; /* Supprimer les marges par défaut du h3 pour un meilleur alignement */
        font-size: 1.25rem; /* Ajuster la taille du texte si nécessaire */
    }

    .contentContainer {
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
        display: none; /* Cache le conteneur initialement */
    }

    .contentContainer.show {
        opacity: 1;
    }

    .content-item {
        display: none; /* Cache tous les items de contenu au début */
    }

    .card-link {
        cursor: pointer;
    }

</style>

<main role="main" class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
            {{--  <div class="col-lg-6 justify-content-end mb-4">
                <button type="button" class="btn mt-2 mb-4 btn-long fw-bold custom-btn btn btn-outline-secondary mt-1" data-toggle="modal" data-target=".bd-example-modal-xl">
                    <i class="fas fa-plus" style="font-size: 16px;"></i> Ajouter
                </button>
                <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                      <div class="modal-content">
                        <div class="modal-body">
                            <form method="POST" action="{{ route('ajouter.faq') }}" enctype="multipart/form-data">
                                @csrf
                              <div class="contenu">
                                <div class="form-group mb-3">
                                    <label for="custom-select">Catégorie</label>
                                    <select class="custom-select" id="categorie" name="categorie">
                                      <option selected>Choisissez une catégorie</option>
                                      <option value="Inscription">Inscription</option>
                                      <option value="Connexion">Connexion</option>
                                      <option value="Produits">Produits</option>
                                      <option value="Commandes">Commandes</option>
                                      <option value="Expéditions">Expéditions</option>
                                      <option value="Blogs">Blogs</option>
                                      <option value="Utilisateurs">Utilisateurs</option>
                                      <option value="Clients">Clients</option>
                                      <option value="Factures">Factures</option>
                                      <option value="Taux de paiement">Taux de paiement</option>
                                      <option value="Rôles">Rôles</option>
                                      <option value="Permissions">Permissions</option>
                                      <option value="Profil">Profil</option>
                                    </select>
                                </div>

                                <label class="form-label mt-4" for="basicFullname">Question</label>
                                <div class="input-group mb-3">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-book" style="font-size:16px;"></i></span>
                                  </div>
                                  <input type="text" class="form-control" name="question" placeholder="Question" aria-label="Titre" aria-describedby="basic-addon1">
                                </div>
                                <label class="form-label mt-1" for="basicFullname">Réponse</label>
                                    <textarea class="form-control" id="reponse" name="reponse"></textarea> <!-- Textarea caché -->
                                <label class="form-label mt-1" for="basicFullname">Image</label>
                                <div class="input-group mb-3">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-upload" style="font-size:16px;"></i></span>
                                  </div>
                                  <input type="file" class="form-control" name="image" placeholder="Image" aria-label="Image" aria-describedby="basic-addon1">
                                </div>

                                <div class="d-flex justify-content-end">
                                  <button type="submit" class="btn btn-primary"><i class="fas fa-plus" style="font-size:16px;"></i>Ajouter</button>
                                </div>
                              </div>
                            </form>

                          </div>
                      </div>
                    </div>
                </div>
            </div>  --}}
            <div class="w-50 mx-auto text-center justify-content-center">
                <h2 class="page-title mb-0">FAQ Interne</h2>
                <p class="lead text-muted">Cliquez sur le sujet qui vous intéresse</p>
            </div>
            <div class="row my-4 cardsContainer">
                <div class="col-6 col-lg-3">
                        <a href="" class="card-link" data-category="commandes">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <i class="fas fa-cart-shopping text-primary" style="font-size:25px"></i>
                                <h3 class="h5 mt-2 mb-1">Commandes</h3>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="expeditions">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <i class="fas fa-paper-plane text-success" style="font-size:25px"></i>
                                <h3 class="h5 mt-2 mb-1">Expéditions</h3>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="blogs">
                        <div class="card shadow mb-4">
                                <div class="card-body">
                                    <i class="fas fa-feather text-warning" style="font-size:25px"></i>
                                    <h3 class="h5 mt-2 mb-1">Blogs</h3>
                                </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="utilisateurs">
                        <div class="card shadow">
                            <div class="card-body">
                                <i class="fas fa-users text-danger" style="font-size:25px"></i>
                                <h3 class="h5 mt-2 mb-1">Utilisateurs</h3>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
            </div> <!-- .row -->

            <div class="row my-4 cardsContainer">
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="clients">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <i class="fas fa-user-check text-primary" style="font-size:25px"></i>
                                <h3 class="h5 mt-2 mb-1">Clients</h3>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="factures">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <i class="fas fa-file text-success" style="font-size:25px"></i>
                                <h3 class="h5 mt-2 mb-1">Factures</h3>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="taux">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                            <i class="fas fa-money-bill text-warning" style="font-size:25px"></i>
                                <h3 class="h5 mt-2 mb-1">Taux</h3>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="roles">
                        <div class="card shadow">
                            <div class="card-body">
                            <i class="fas fa-shield text-danger" style="font-size:25px"></i>
                                <h3 class="h5 mt-2 mb-1">Rôles</h3>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
            </div> <!-- .row -->
            {{--  <div class="row my-4 cardsContainer">
                <div class="col-6 col-lg-3">
                    <a href="" class="card-link" data-category="permissions">
                        <div class="card shadow">
                        <div class="card-body">
                            <i class="fas fa-key text-info" style="font-size:25px"></i>
                            <h3 class="h5 mt-2 mb-1">Permissions</h3>
                        </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </a>
                </div> <!-- .col-md-->
            </div>  --}}
        </div> <!-- .col-12 -->

        <div class="col-12">
            <div class="h3 titleCategory"></div>
            <div class="row">
                <div class="col-lg-6 justify-content-start mb-4 btn-retour d-none">
                    <a class="btn btn-outline-secondary mt-1"><i class="fas fa-chevron-left"></i> Retour</a>
                </div>
            </div>
            <div class="row contentContainer" style="display: none;">
                <div class="col-md-12" id="faq-content-container">
                    <div class="accordion w-100" id="accordion1">
                        @foreach ($faqAs as $index => $faq)
                            <div class="card shadow">
                                <div class="card-header" id="heading{{ $index }}">
                                    <a role="button" style="text-decoration:none" href="#collapse{{ $index }}" data-toggle="collapse" data-target="#collapse{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}">
                                        <strong>{{ $faq->question }}</strong>
                                    </a>
                                </div>
                                <div id="collapse{{ $index }}" class="collapse" aria-labelledby="heading{{ $index }}" data-parent="#accordion1">
                                    <div class="card-body">
                                        {{ $faq->reponse }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div> <!-- /.col -->


            </div> <!-- end section -->
        </div>
    </div> <!-- .container-fluid -->

    {{--  <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.cardsContainer .card-link');
            const contentContainer = document.querySelector('.contentContainer');
            const contentItems = document.querySelectorAll('.contentContainer .content-item');

            function showContent(targetId) {
                // Cache toutes les sections de contenu
                contentItems.forEach(item => {
                    item.style.display = 'none';
                });

                // Affiche le conteneur de contenu
                contentContainer.style.display = 'block';
                setTimeout(() => {
                    // Affiche le contenu cible avec une animation
                    const targetContent = document.getElementById(targetId);
                    if (targetContent) {
                        targetContent.style.display = 'block';
                    }
                    contentContainer.classList.add('show');
                }, 10); // Un petit délai pour permettre à l'affichage de s'activer avant d'ajouter la classe show
            }

            cards.forEach(card => {
                card.addEventListener('click', function (event) {
                    event.preventDefault(); // Empêche le comportement par défaut du lien
                    const targetId = this.getAttribute('data-target');
                    hideAllCards();
                    showContent(targetId);
                });
            });


        });
    </script>  --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
     <script>
        document.addEventListener('DOMContentLoaded', function () {

            const cards = document.querySelectorAll('.cardsContainer .card-link');
            const contentContainer = document.querySelector('.contentContainer');
            const accordionContainer = document.getElementById('accordion1');
            const boutonRetour = document.querySelector('.btn-retour');

            function hideAllCards() {
                document.querySelectorAll('.cardsContainer .col-6').forEach(card => {
                    card.style.display = 'none';
                });
            }

            function showAllCards() {
                document.querySelectorAll('.cardsContainer .col-6').forEach(card => {
                    card.style.display = 'block';
                });
            }

            function showContent(faqs) {
                console.log(faqs);
                accordionContainer.innerHTML = ''; // Clear existing content

                faqs.forEach((faq, index) => {
                    const cardHtml = `
                    <div class="col-12">
                        <div class="row">
                            <div class="col-6 card shadow">
                                <div class="card-header" id="heading${index}">
                                    <a role="button" style="text-decoration:none" href="#collapse${index}" data-toggle="collapse" data-target="#collapse${index}" aria-expanded="false" aria-controls="collapse${index}">
                                        <strong>${faq.question}</strong>
                                    </a>
                                </div>
                                <div id="collapse${index}" class="collapse" aria-labelledby="heading${index}" data-parent="#accordion1">
                                    <div class="card-body">
                                        ${faq.reponse}
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div id="collapse${index}" class="collapse" aria-labelledby="heading${index}" data-parent="#accordion1">
                                <div class="card-body">
                                        ${faq.image ?
                                        `<a href="/public/img/faqAdmin/${faq.image}" data-lightbox="faq-image-${index}" data-title="${faq.question}">
                                            <img src="/public/img/faqAdmin/${faq.image}" alt="${faq.question}" class="img-fluid mb-3"/>
                                        </a>` : ''}
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    `;
                    accordionContainer.innerHTML += cardHtml;
                });

                // Affiche le conteneur de contenu avec animation
                contentContainer.style.display = 'block';
                setTimeout(() => {
                    contentContainer.classList.add('show');
                }, 10);
            }

            function hideContent() {
                accordionContainer.innerHTML = '';
            }

            function showRetour(category) {
                showTitle(category);
                boutonRetour.classList.remove('d-none');
            }

            function showTitle(category) {
                document.querySelector(".titleCategory").innerHTML = capitalizeFirstLetter(category);
            }

            function hideTitle() {
                document.querySelector(".titleCategory").innerHTML = "";
            }

            function capitalizeFirstLetter(str) {
                if (str.length === 0) return str;
                return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
            }

            // cacher button
            document.querySelector('.btn-retour').addEventListener('click', function() {
                hideTitle();
                showAllCards();
                hideContent();
                boutonRetour.classList.add('d-none');
            });
            

            cards.forEach(card => {
                card.addEventListener('click', function (event) {
                    event.preventDefault(); // Empêche le comportement par défaut du lien
                    const category = this.getAttribute('data-category'); // Utilise 'data-category'

                    showRetour(category);
                    hideAllCards();

                    // Fetch FAQs for the selected category
                    fetch(`/faqs/${category}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            showContent(data);
                        })
                        .catch(error => console.error('Error fetching FAQs:', error));
                });
            });

        });

    </script>

  </main> <!-- main -->
@endsection
