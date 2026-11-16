<x-Layout title="Home">

<x-success-message/>
<x-form-errors/>
<section id="homeCarousel">
    @forelse ($slides as $slide)
        <div class="homeSlide">
            <img src="{{asset('assets/images/' . $slide->image)}}" alt="{{$slide->title}}">

            <div class="homeSlideContent">
                <h1>{{$slide->title}}</h1>
                <p>{{$slide->description}}</p>
            </div>

        </div>
    @empty
        <p>No slides available!</p>
    @endforelse
    
    <button id="prevSlide">❮❮</button>
    <button id="nextSlide">❯❯</button>
</section>

<h1 id="homeHeader">Featured Products</h1>

<p>Handpicked recommendations for you</p>

<main id="productsMain">

    @forelse ($featuredProducts as $product)
        <div class="productDiv">

            <div class="productImageDiv">
                <img src="{{asset('assets/images/' . $product->image)}}" alt="{{$product->name}}">
            </div>
            
            <h2>{{$product->name}}</h2>
            <p>{{$product->quantity}} Item Available</p>
            <div class="homeProductDescription">
                {{$product->description}}
            </div>

            <div class="productPButtons">
                <p class="productPrice">${{$product->price}}</p>

                <div class="productButtons">
                    <form method="GET" action="{{route('product.show', $product->id)}}">
                        <button type="submit">View</button>
                    </form>

                    <form method="POST" action="{{route('cart.add', $product->id)}}">
                        <input type="number" value="1" min="1" name="quantity" id="quantity" hidden>
                        <button type="submit">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p>No featured products available!</p>
    @endforelse

</main>


<h1 id="homeHeader">All Products</h1>

<p>Explore our complete collection</p>

<main id="productsMain">

    @forelse ($products as $product)
        <div class="productDiv">

            <div class="productImageDiv">
                <img src="{{asset('assets/images/' . $product->image)}}" alt="{{$product->name}}">
            </div>
            
            <h2>{{$product->name}}</h2>
            <p>{{$product->quantity}} Item Available</p>
            <div class="homeProductDescription">
                {{$product->description}}
            </div>
            <p class="productPrice">${{$product->price}} $</p>

            <div class="productButtons">
                
                <form method="GET" action="{{route('product.show', $product->id)}}">
                    <button type="submit">View</button>
                </form>
                <form method="POST" action="{{route('cart.add', $product->id)}}">
                        <input type="number" value="1" min="1" name="quantity" id="quantity" hidden>
                        <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    @empty
        <p>No products available!</p>
    @endforelse
</main>

<script src="{{asset('assets/scripts/carousel.js')}}"></script>
</x-Layout>