@extends('Merchant.Merchantbase')

@section('content')
<section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card shadow-lg border-0">
          <div class="row g-0">
            <div class="col-md-5 text-center bg-light">
              @if($product->product_image)
                <img src="{{ asset('ProductImage/' . $product->product_image) }}" class="img-fluid p-4" alt="Product Image"
                  style="max-height: 350px;" />
              @else
                <div class="py-5">No Image Available</div>
              @endif
            </div>
            <div class="col-md-7">
              <div class="card-body">
                <h3 class="card-title fw-bold mb-3 text-primary">{{ $product->product_name }}</h3>

                <p class="text-muted mb-2"><strong>Category:</strong> <span>{{ $product->category }}</span></p>

                <p class="mb-2"><strong>Price per Unit:</strong> ₹ <span id="unitPrice">{{ $product->price_per_unit }}</span></p>

                <p class="mb-2"><strong>Available Quantity:</strong> <span>{{ $product->quantity }}</span> kg</p>

                <p class="mb-2"><strong>Status:</strong>
                  @if($product->status == 'AVAILABLE' || $product->status == 'Available')
                    <span class="badge badge-success">Available</span>
                  @else
                    <span class="badge badge-danger">Out of Stock</span>
                  @endif
                </p>

                <hr>
                <p class="mb-1"><strong>Sold by:</strong> <span>{{ $product->farmer->name ?? 'Local Farmer' }}</span></p>
                <p class="mb-1"><strong>Contact:</strong> <span>{{ $product->farmer->contact_number ?? 'N/A' }}</span></p>
                <p class="mb-3"><strong>Location:</strong> <span>{{ $product->farmer->address ?? 'N/A' }}</span></p>

                <form id="buyForm" onsubmit="event.preventDefault(); startPayment();">
                    <div class="d-flex mb-2">
                        <input type="hidden" id="productId" name="productId" value="{{ $product->id }}" />
                        <input type="number" id="buyQty" name="buyQuantity" min="1" max="{{ $product->quantity }}" class="form-control me-2" placeholder="Enter quantity" required />
                        <button type="submit" class="btn btn-success" {{ $product->quantity <= 0 ? 'disabled' : '' }}>🛒 Confirm Purchase</button>
                    </div>
                    <div id="totalCost" class="alert alert-info d-none">💰 <strong>Total Price :</strong> ₹ <span id="totalAmount">0</span></div>
                </form>

              </div>
            </div>
          </div>
        </div>

        <div class="mt-4 text-center">
          <a href="{{ url('/Merchant/MerchantDashboard') }}" class="btn btn-outline-primary">⬅️ Back to Products</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
  function startPayment() {
      const qty = parseInt(document.getElementById("buyQty").value);
      const productId = document.getElementById("productId").value;

      if (isNaN(qty) || qty <= 0) {
          alert("Please enter a valid quantity.");
          return;
      }

      fetch(`{{ url('/Merchant/create-order') }}?productId=${productId}&quantity=${qty}`)
          .then(response => response.json())
          .then(data => {
              if (data.error) {
                  alert("Error: " + data.error);
                  return;
              }
              const options = {
                  key: data.razorpayKeyId,
                  amount: data.amount,
                  currency: data.currency,
                  name: "Agritrade Hub",
                  description: "Product Purchase",
                  order_id: data.orderId,
                  handler: function (response) {
                      const form = document.createElement("form");
                      form.method = "post";
                      form.action = "{{ url('/Merchant/verify_payment') }}";

                      form.innerHTML = `
                          <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                          <input type="hidden" name="paymentId" value="${response.razorpay_payment_id || 'pay_demo_' + Date.now()}" />
                          <input type="hidden" name="orderId" value="${response.razorpay_order_id || data.orderId}" />
                          <input type="hidden" name="signature" value="${response.razorpay_signature || 'sig_demo'}" />
                          <input type="hidden" name="productId" value="${productId}" />
                          <input type="hidden" name="buyQuantity" value="${qty}" />
                      `;
                      document.body.appendChild(form);
                      form.submit();
                  },
                  prefill: {
                      name: "{{ session('loggedInMerchant')->name ?? '' }}",
                      email: "{{ session('loggedInMerchant')->email ?? '' }}"
                  },
                  theme: {
                      color: "#1f6306"
                  }
              };
              const rzp = new Razorpay(options);
              rzp.on('payment.failed', function (resp){
                  alert("Payment Failed: " + resp.error.description);
              });
              rzp.open();
          })
          .catch(err => {
              console.error(err);
              alert("Payment error. Please try again.");
          });
  }

  // Dynamic price calculation
  const qtyInput = document.getElementById("buyQty");
  const pricePerUnit = parseFloat(document.getElementById("unitPrice").innerText);
  const totalDiv = document.getElementById("totalCost");
  const totalAmount = document.getElementById("totalAmount");

  if (qtyInput) {
      qtyInput.addEventListener("input", function () {
          const qty = parseInt(this.value);
          if (!isNaN(qty) && qty > 0) {
              const total = pricePerUnit * qty;
              totalAmount.innerText = total.toFixed(2);
              totalDiv.classList.remove("d-none");
          } else {
              totalDiv.classList.add("d-none");
          }
      });
  }
  </script>

  @if(session('msg'))
  <script>
  async function generateReceiptPDF() {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF();

      const product = "{{ $product->product_name }}";
      const quantity = parseFloat("{{ session('quantity', 1) }}") || 1;
      const pricePerUnit = parseFloat("{{ $product->price_per_unit }}") || 0;
      const transactionId = "{{ session('transactionId', 'N/A') }}";

      const seller = {
          name: "{{ $product->farmer->name ?? 'Local Farmer' }}",
          contact: "{{ $product->farmer->contact_number ?? 'N/A' }}",
          location: "{{ $product->farmer->address ?? 'N/A' }}"
      };
      const buyer = {
          name: "{{ session('loggedInMerchant')->name ?? 'Merchant' }}",
          email: "{{ session('loggedInMerchant')->email ?? 'N/A' }}"
      };

      const totalAmount = quantity * pricePerUnit;
      const paymentDate = new Date().toLocaleString();

      doc.setFillColor(31, 99, 6);
      doc.rect(0, 0, 210, 30, 'F');

      doc.setTextColor(255, 255, 255);
      doc.setFontSize(20);
      doc.setFont("helvetica", "bold");
      doc.text("AGRITRADE HUB", 105, 15, { align: "center" });
      doc.setFontSize(12);
      doc.text("Official Purchase Receipt", 105, 23, { align: "center" });

      doc.setTextColor(0, 0, 0);
      doc.setFontSize(12);
      doc.setFont("helvetica", "normal");

      let y = 45;
      const lineHeight = 10;

      doc.setDrawColor(31, 99, 6);
      doc.setLineWidth(0.8);
      doc.rect(15, y - 8, 180, 75);

      doc.setFont("helvetica", "bold");
      doc.text("Product Details:", 20, y);
      doc.setFont("helvetica", "normal");
      y += lineHeight;
      doc.text(`Name          : ${product}`, 20, y);
      y += lineHeight;
      doc.text(`Quantity      : ${quantity} kg`, 20, y);
      y += lineHeight;
      doc.text(`Price/Unit    : Rs. ${pricePerUnit.toFixed(2)}`, 20, y);
      y += lineHeight;
      doc.text(`Total Amount  : Rs. ${totalAmount.toFixed(2)}`, 20, y);
      y += lineHeight;
      doc.text(`Transaction ID: ${transactionId}`, 20, y);
      y += lineHeight;
      doc.text(`Payment Date  : ${paymentDate}`, 20, y);

      y += 20;
      doc.rect(15, y - 8, 85, 45);
      doc.setFont("helvetica", "bold");
      doc.text("Seller Details:", 20, y);
      doc.setFont("helvetica", "normal");
      y += lineHeight;
      doc.text(`Name     : ${seller.name}`, 20, y);
      y += lineHeight;
      doc.text(`Contact  : ${seller.contact}`, 20, y);
      y += lineHeight;
      doc.text(`Location : ${seller.location}`, 20, y);

      y -= 25;
      doc.rect(110, y - 8, 85, 45);
      doc.setFont("helvetica", "bold");
      doc.text("Buyer Details:", 115, y);
      doc.setFont("helvetica", "normal");
      y += lineHeight;
      doc.text(`Name  : ${buyer.name}`, 115, y);
      y += lineHeight;
      doc.text(`Email : ${buyer.email}`, 115, y);

      doc.setDrawColor(0);
      doc.setLineWidth(0.5);
      doc.line(15, 235, 195, 235);

      doc.setFont("helvetica", "italic");
      doc.setFontSize(13);
      doc.setTextColor(31, 99, 6);
      doc.text("Thank you for shopping with Agritrade Hub!", 105, 250, { align: "center" });

      doc.save(`Receipt_${transactionId}.pdf`);
  }

  Swal.fire({
      title: 'Order Placed!',
      text: 'Order placed and payment completed successfully.',
      icon: 'success',
      showCancelButton: true,
      confirmButtonText: 'Download Receipt',
      cancelButtonText: 'OK',
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#aaa'
  }).then((result) => {
      if (result.isConfirmed) {
          generateReceiptPDF();
      }
  });
  </script>
  @endif

  @if(session('error'))
  <script>
      alert("{{ session('error') }}");
  </script>
  @endif
</section>
@endsection
