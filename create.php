

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .table th { background-color: #e9ecef; }
        .btn-action { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
        .price { font-weight: 600; color: #198754; }
        .stock-low { color: #dc3545; }
        .stock-ok { color: #198754; }
    </style>
</head>
<body>
  
                        <form method="POST" action="products.php">
                            <!-- ============================================= -->
                            <!-- TODO 7: CHAMP CACHÉ POUR L'ID EN MODE ÉDITION -->
                            <!-- ============================================= -->
                            <!-- 
                            Instructions:
                            - Si en mode édition ($editMode), ajoutez un input hidden avec l'id du produit
                            
                            Exemple:
                            <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
                            -->
                            
                            <!-- Votre code PHP ici... -->
                            
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Nom du produit <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Ex: iPhone 15"
                                       value="<?php /* TODO: En mode édition, afficher $editProduct['name'] */ ?>"
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" 
                                          id="description" 
                                          name="description" 
                                          rows="3"
                                          placeholder="Description du produit..."><?php /* TODO: En mode édition, afficher $editProduct['description'] */ ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="price" class="form-label">
                                    Prix (€) <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control" 
                                       id="price" 
                                       name="price" 
                                       step="0.01" 
                                       min="0"
                                       placeholder="Ex: 99.99"
                                       value="<?php /* TODO: En mode édition, afficher $editProduct['price'] */ ?>"
                                       required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantité en stock</label>
                                <input type="number" 
                                       class="form-control" 
                                       id="quantity" 
                                       name="quantity" 
                                       min="0"
                                       placeholder="Ex: 50"
                                       value="<?php /* TODO: En mode édition, afficher $editProduct['quantity'], sinon 0 */ ?>">
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg"></i>enregistrer
                                    <a href="insert.php" >
                                   
                                </a>

                                </button>
                                 <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-x-lg"></i> Annuler
                                </a>
                                <!-- TODO: En mode édition, afficher un bouton "Annuler" qui redirige vers products.php -->
                                <!-- 
                                <?php if ($editMode): ?>
                               
                                <?php endif; ?>
                                -->
                            </div>
                        </form>
                        <body>

