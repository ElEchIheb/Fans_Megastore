@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center text-primary"><i class="bi bi-bag-check"></i> Validation de commande</h2>

    @php $total = 0; @endphp

    <div class="table-responsive shadow-sm border rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    @php
                        $quantity = $cart[$product->id]['quantity'];
                        $price = $cart[$product->id]['price'];
                        $lineTotal = $quantity * $price;
                        $total += $lineTotal;
                    @endphp
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td><span class="badge bg-secondary">{{ $quantity }}</span></td>
                        <td>{{ number_format($price, 2) }} DT</td>
                        <td>{{ number_format($lineTotal, 2) }} DT</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <h4 class="fw-bold">🧾 Sous-total : <span class="text-success" id="subtotal">{{ number_format($total, 2) }} DT</span></h4>

        @php $userPoints = auth()->user()->points; @endphp

        @if($userPoints >= 100)
        <form method="POST" action="{{ route('checkout.confirm') }}" class="mt-4">
            @csrf

            <div class="alert alert-info">
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" id="usePoints" name="use_points" value="1">
                    <label class="form-check-label" for="usePoints">
                        Utiliser mes points fidélité ({{ $userPoints }} disponibles)
                    </label>
                </div>

                <div id="pointsInputDiv" style="display: none;">
                    <label for="points_to_use">Nombre de points à utiliser :</label>
                    <input type="number" name="points_to_use" id="points_to_use" class="form-control w-25"
                           min="100" max="{{ $userPoints }}" step="10" value="100">
                    <p class="mt-2 mb-0">Réduction estimée : <strong id="discount">0 DT</strong></p>
                </div>
            </div>

            <h4 class="fw-bold">💰 Total à payer :
                <span class="text-danger" id="finalTotal">{{ number_format($total, 2) }} DT</span>
            </h4>

            <button type="submit" class="btn btn-success btn-lg mt-3">
                <i class="bi bi-check-circle-fill"></i> Confirmer la commande
            </button>
        </form>
        @else
            <h4 class="fw-bold">💰 Total à payer :
                <span class="text-danger">{{ number_format($total, 2) }} DT</span>
            </h4>

            <form method="POST" action="{{ route('checkout.confirm') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="bi bi-check-circle-fill"></i> Confirmer la commande
                </button>
            </form>
        @endif
    </div>
</div>

<script>
    const checkbox = document.getElementById('usePoints');
    const pointsInputDiv = document.getElementById('pointsInputDiv');
    const pointsInput = document.getElementById('points_to_use');
    const discountText = document.getElementById('discount');
    const finalTotalText = document.getElementById('finalTotal');
    const originalTotal = {{ $total }};

    function updateDiscountAndTotal() {
        let points = parseInt(pointsInput.value || 0);
        let discount = points * 0.1;
        let finalTotal = Math.max(originalTotal - discount, 0).toFixed(2);

        discountText.innerText = discount.toFixed(2) + ' DT';
        finalTotalText.innerText = finalTotal + ' DT';
    }

    checkbox.addEventListener('change', function () {
        pointsInputDiv.style.display = this.checked ? 'block' : 'none';
        updateDiscountAndTotal();
    });

    pointsInput.addEventListener('input', updateDiscountAndTotal);
</script>
@endsection
