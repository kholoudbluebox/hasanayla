<?php include 'header.php'; ?>

<div class="breadcrumbs-area position-relative">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="breadcrumb-content position-relative section-content">
                    <h3 class="title-3"><?php echo t('shopping cart'); ?></h3>
                    <ul>
                        <li><a href="index.php"><?php echo t('home'); ?></a></li>
                        <li><?php echo t('shopping cart'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cart-main-wrapper mt-no-text">
    <div class="container custom-area">

        <div class="row">
            <div class="col-lg-12 col-custom">

                <div class="cart-table table-responsive">
                    <table class="table table-bordered">

                        <thead>
                        <tr>
                            <th class="pro-thumbnail"><?php echo t('image'); ?></th>
                            <th class="pro-title"><?php echo t('product'); ?></th>
                            <th class="pro-price"><?php echo t('price'); ?></th>
                            <th class="pro-quantity"><?php echo t('quantity'); ?></th>
                            <th class="pro-subtotal"><?php echo t('total'); ?></th>
                            <th class="pro-remove"><?php echo t('remove'); ?></th>
                        </tr>
                        </thead>

                        <tbody id="cartItems">
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-lg-5 ml-auto col-custom">

                <div class="cart-calculator-wrapper">

                    <div class="cart-calculate-items">

                        <h3><?php echo t('cart totals'); ?></h3>

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <td><?php echo t('sub total'); ?></td>
                                    <td id="subTotal">$0.00</td>
                                </tr>

                                <tr>
                                    <td><?php echo t('shipping'); ?></td>
                                    <td>$0.00</td>
                                </tr>

                                <tr class="total">
                                    <td><?php echo t('total'); ?></td>
                                    <td class="total-amount" id="grandTotal">$0.00</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                    <a href="checkout.php"
                       class="btn flosun-button primary-btn rounded-0 black-btn w-100">
                        <?php echo t('proceed to checkout'); ?>
                    </a>

                </div>

            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>

<script>

function loadCart() {

    let cart = JSON.parse(localStorage.getItem('cart') || '[]');

    let tbody = document.getElementById('cartItems');

    if(cart.length === 0){

        tbody.innerHTML = `
        <tr>
            <td colspan="6" class="text-center p-5">
                <?php echo t('cart empty'); ?>
            </td>
        </tr>
        `;

        return;
    }

    let html = '';
    let total = 0;

    cart.forEach((item,index)=>{

        let price = parseFloat(item.price);
        let qty   = parseInt(item.qty);

        let rowTotal = price * qty;

        total += rowTotal;

        html += `
        <tr>

            <td class="pro-thumbnail">
                <img src="${item.image}"
                     class="img-fluid"
                     style="width:80px">
            </td>

            <td class="pro-title">
                ${item.name}
            </td>

            <td class="pro-price">
                <span>$${price.toFixed(2)}</span>
            </td>

            <td class="pro-quantity">

                <button class="btn btn-sm btn-secondary"
                        onclick="changeQty(${index},-1)">
                    -
                </button>

                <span style="padding:0 10px;">
                    ${qty}
                </span>

                <button class="btn btn-sm btn-secondary"
                        onclick="changeQty(${index},1)">
                    +
                </button>

            </td>

            <td class="pro-subtotal">
                <span>$${rowTotal.toFixed(2)}</span>
            </td>

            <td class="pro-remove">
                <a href="javascript:void(0)"
                   onclick="removeItem(${index})">
                    <i class="lnr lnr-trash"></i>
                </a>
            </td>

        </tr>
        `;
    });

    tbody.innerHTML = html;

    document.getElementById('subTotal').innerHTML =
        '$' + total.toFixed(2);

    document.getElementById('grandTotal').innerHTML =
        '$' + total.toFixed(2);
}

function changeQty(index,change){

    let cart = JSON.parse(localStorage.getItem('cart') || '[]');

    cart[index].qty += change;

    if(cart[index].qty <= 0){
        cart.splice(index,1);
    }

    localStorage.setItem('cart', JSON.stringify(cart));

    loadCart();
}

function removeItem(index){

    let cart = JSON.parse(localStorage.getItem('cart') || '[]');

    cart.splice(index,1);

    localStorage.setItem('cart', JSON.stringify(cart));

    loadCart();
}

loadCart();

</script>