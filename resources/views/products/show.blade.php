<x-Layout title="Show Product">

    <main id="showProductMain">

        <div id="allImagesDiv">
            <div id="MainImageDiv">
                <img id="mainProductImage" src="{{asset('assets/images/' . $product->image)}}">
            </div>

            <div id="productImagesDiv">
                @foreach ($product->images as $image)
                    <img class="productThumbnail" src="{{asset('assets/images/' . $image->image)}}" alt="{{$product->name}}">
                @endforeach
            </div>
        </div>
        <div id="productDetails">
            <h1>{{$product->name}}</h1>
            <p>{{$product->description}}</p>
            <h1 class="productPrice">{{$product->price}} $</h1>
            
            <form method="POST" action="{{route('cart.add', $product)}}">
                <div id="labelQuantButton">
                    <label for="quantity">
                        Quantity
                    </label>

                    <input type="number" value="1" min="1" name="quantity" id="quantity">
                    
                    <button>Add to Cart</button>
                </div>
            </form>

            <p>Additional Details:</p>
            <ul>
                <li>{{$product->details}}</li>
            </ul>

            <x-form-errors/>
            <x-success-message/>
        </div>
    </main>
</x-Layout>
