<style>
    .form-control {
        border-radius: 10px;
        padding: 10px;
        background-color: #f0f0f0;
        color: #333;
    }

    .form-control:focus {
        border-color: #00ff00;
        box-shadow: 0 0 5px rgba(0, 255, 0, 0.7);
    }

    label {
        font-weight: bold;
        color: white;
    }
</style>

{{-- Formulaire produit --}}
<div class="mb-3">
    <label for="name">Nom</label>
    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}">
</div>

<div class="mb-3">
    <label for="description">Description</label>
    <textarea id="description" name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="price">Prix</label>
    <input type="number" id="price" name="price" step="0.01" class="form-control" value="{{ old('price', $product->price ?? '') }}">
</div>

<div class="mb-3">
    <label for="stock">Stock</label>
    <input type="number" id="stock" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? '') }}">
</div>

<div class="mb-3">
    <label for="image">Image du produit</label>
    <input type="file" id="image" name="image" class="form-control">
</div>

{{-- Affichage de l'image actuelle si en mode édition --}}
@if(isset($product) && $product->image)
    <div class="mb-3">
        <img src="{{ asset('storage/' . $product->image) }}" alt="Image produit" style="max-width: 150px; border-radius: 10px; border: 1px solid #ccc;">
    </div>
@endif
