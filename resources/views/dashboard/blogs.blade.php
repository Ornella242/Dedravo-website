@extends("app")

@section("content")

<style>
    .outer-circle {
        width: 25px;
        height: 25px;
        border: 2px solid #ccc;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .circle-icon {
        width: 15px; /* Diamètre du cercle */
        height: 15px; /* Diamètre du cercle */
        background-color: #F9DD00; /* Couleur de fond */
        border-radius: 50%; /* Pour créer un cercle */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .circle-icon i {
        font-size: 10px;
        color: #FFF;
    }

    .custom-btn {
        background-color: #F9DD00;
        border-color: #F9DD00;
        color: #000; /*
    }

    .custom-btn:hover {
        background-color: #e6c100;
        border-color: #e6c100;
        color: #000;
    }
</style>

<main role="main" class="main-content">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12">
          <h2 class="mb-2 page-title">Blogs</h2>
          <div class="mt-1">
            @include('alerts.alert-message')
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
          <div class="row my-4 tablediv">
            <!-- Small table -->
            <div style="margin-left:2%">
                @if(auth()->user()->hasPermission('ajout_des_blogs'))
                    <button type="button" class="btn mt-2 mb-4 btn-long fw-bold custom-btn" data-toggle="modal" data-target=".bd-example-modal-xl">
                        <i class="fas fa-feather" style="font-size: 16px;"></i> Ajouter un post
                    </button>
                    <div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl" role="document">
                          <div class="modal-content">
                            <div class="modal-body">
                                <form method="POST" action="{{ route('ajouter.post') }}" enctype="multipart/form-data">
                                    @csrf
                                  <div class="contenu">
                                    <label class="form-label mt-4" for="basicFullname">Titre</label>
                                    <div class="input-group mb-3">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1"><i class="fas fa-book" style="font-size:16px;"></i></span>
                                      </div>
                                      <input type="text" class="form-control" name="titre" placeholder="Titre" aria-label="Titre" aria-describedby="basic-addon1">
                                    </div>
                                    <label class="form-label mt-1" for="basicFullname">Description</label>
                                        <div id="editor" style="height: 300px;"></div> <!-- Éditeur Quill -->
                                        <textarea class="form-control d-none" id="description" name="description" style="display:none;"></textarea> <!-- Textarea caché -->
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
                @endif
            </div>

            <div class="col-md-12">
              <div class="card shadow">
                <div class="card-body">
                  <!-- table -->
                  <div class="tablediv">
                      <table class="table datatables" id="dataTable-1">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Créé par</th>
                            <th>Date de publication</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach($blogs as $blog)
                               <tr>
                                    <td>{{$blog->id}}</td>
                                    <td>{{$blog->titre}}</td>
                                    <td>{!! $firstTwoSentences[$blog->id] !!}</td>
                                    <td>{{$blog->user->prenom .' '. $blog->user->nom}}</td>
                                    <td>{{$blog->created_at->locale('fr')->diffForHumans() }}</td>
                                    <td>
                                        @if(auth()->user()->hasPermission('modification_des_blogs'))
                                            <button type="button" class="btn mt-2" data-toggle="modal" data-target=".bd-example-modal-xl-{{ $blog->id }}">
                                                <i class="fas fa-eye text-success" style="font-size:16px;"></i>
                                            </button>
                                        @endif
                                        <div class="modal fade bd-example-modal-xl-{{ $blog->id }}" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-xl" role="document">
                                              <div class="modal-content">
                                                <div class="modal-body">
                                                    <form method="POST" action="{{ route('blogs.update', ['blog' => $blog->id]) }}" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                      <div class="contenu">
                                                        <label class="form-label mt-4" for="basicFullname">Titre</label>
                                                        <div class="input-group mb-3">
                                                          <div class="input-group-prepend">
                                                            <span class="input-group-text" id="basic-addon1"><i class="fas fa-book" style="font-size:16px;"></i></span>
                                                          </div>
                                                          <input type="text" class="form-control" name="titre" value="{{ $blog->titre }}" aria-label="Titre" aria-describedby="basic-addon1">
                                                        </div>
                                                        <label class="form-label mt-1" for="basicFullname">Description</label>
                                                        <div class="editor-modif" style="height: 300px;"></div> <!-- Éditeur Quill -->
                                                        <textarea class="form-control d-none description-modif" name="description" style="display:none;">{!! $blog->description !!}</textarea> <!-- Textarea caché -->

                                                        <label class="form-label mt-1" for="basicFullname">Image actuelle du post</label>
                                                        <div class="input-group mb-3">
                                                            @if ($blog->image)
                                                                <img src="{{ asset('img/article/' . $blog->image) }}" alt="Image actuelle de l'article" style="max-width: 200px;">
                                                            @else
                                                                <p>Aucune image actuelle disponible</p>
                                                            @endif
                                                        </div>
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
                                        @if(auth()->user()->hasPermission('suppression_des_blogs'))
                                            <a href="#" style="text-decoration: none" data-toggle="modal" data-target="#modal-blog-delete-{{ $blog->id }}">
                                                <i class="fas fa-trash text-danger" style="font-size:16px;"></i>
                                            </a>
                                        @endif
                                        <!-- Modal de confirmation de suppression -->
                                        <div class="modal fade" id="modal-blog-delete-{{ $blog->id }}" tabindex="-1" role="dialog" aria-labelledby="modal-blog-delete-label-{{ $blog->id }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modal-blog-delete-label-{{ $blog->id }}">Confirmation de suppression</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Êtes-vous sûr de vouloir supprimer ce post ?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                        <form action="{{ route('blogs.destroy', ['blog' => $blog->id]) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Supprimer</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                      </table>
                  </div>
                </div>
              </div>
            </div> <!-- simple table -->
        </div> <!-- .col-12 -->
      </div> <!-- .row -->
    </div> <!-- .container-fluid -->
    </main> <!-- main -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var editor = document.getElementById('editor');
            if (editor) {
                var toolbarOptions = [
                    [{ 'font': [] }],
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'header': 1 }, { 'header': 2 }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    [{ 'script': 'sub' }, { 'script': 'super' }],
                    [{ 'indent': '-1' }, { 'indent': '+1' }],
                    [{ 'direction': 'rtl' }],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    ['clean']
                ];

                var quill = new Quill(editor, {
                    modules: {
                        toolbar: toolbarOptions
                    },
                    theme: 'snow'
                });

                // Pré-remplir l'éditeur avec le contenu existant
                var descriptionContent = document.getElementById('description').value;
                quill.root.innerHTML = descriptionContent;

                quill.on('text-change', function(delta, oldDelta, source) {
                    var htmlContent = quill.root.innerHTML;
                    document.getElementById('description').value = htmlContent;
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sélectionnez tous les éléments avec la classe 'editor-modif'
            var editorsModif = document.querySelectorAll('.editor-modif');

            // Parcourez chaque éditeur Quill
            editorsModif.forEach(function(editorModif) {
                var quill = new Quill(editorModif, {
                    modules: {
                        toolbar: [
                            [{ 'font': [] }],
                            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            ['blockquote', 'code-block'],
                            [{ 'header': 1 }, { 'header': 2 }],
                            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                            [{ 'script': 'sub' }, { 'script': 'super' }],
                            [{ 'indent': '-1' }, { 'indent': '+1' }],
                            [{ 'direction': 'rtl' }],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            ['clean']
                        ]
                    },
                    theme: 'snow'
                });

                // Trouvez le champ caché associé à cet éditeur
                var descriptionHidden = editorModif.nextElementSibling; // Le champ caché suivant l'éditeur

                // Pré-remplir l'éditeur avec le contenu existant
                var descriptionContent = descriptionHidden.value;
                quill.root.innerHTML = descriptionContent;

                // Mettre à jour le champ caché lorsque le contenu de l'éditeur change
                quill.on('text-change', function(delta, oldDelta, source) {
                    var htmlContent = quill.root.innerHTML;
                    descriptionHidden.value = htmlContent;
                });
            });
        });
    </script>

@endsection
