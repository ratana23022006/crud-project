<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style>
        .body {
            background-image: url("https://img.freepik.com/free-photo/3d-rendering-classic-interior_23-2150943457.jpg?semt=ais_rp_50_assets&w=740&q=80");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        .title-text {
            font-size: 40px;
            font-weight: bold;

            background: linear-gradient(45deg, red, blue, yellow);

            background-clip: text;
            -webkit-background-clip: text;

            color: transparent;
            -webkit-text-fill-color: transparent;
            animation: titleMove 3s infinite ease-in-out;
        }

        @keyframes titleMove {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .img-box {
            width: 45px;
            height: 45px;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
            margin: auto;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }

        .img-box:hover .product-img {
            transform: scale(1.2) rotate(3deg);
        }

        .modal.fade .modal-dialog {
            transform: translateY(-50px);
            transition: transform 0.5s ease, opacity 0.5s ease;
            opacity: 0;
        }

        .modal.fade.show .modal-dialog {
            transform: translateY(0);
            opacity: 1;
        }

        .modal-header {
            background: linear-gradient(90deg, #4e73df, #1cc88a);
            color: #fff;
            border-bottom: none;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }

        .modal-body label {
            font-weight: bold;
            color: #343a40;
        }

        .modal-body input.form-control {
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .modal-body input.form-control:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 8px rgba(28, 200, 138, 0.3);
        }

        .modal-footer .btn {
            border-radius: 0.5rem;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .modal-footer .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .modal-content {
            border-radius: 1rem;
            overflow: hidden;
            animation: popUp 0.5s ease forwards;
        }

        @keyframes popUp {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-backdrop.show {
            opacity: 0.6;
            backdrop-filter: blur(3px);
        }
        .style{
            padding: 3px;
            background-color: green;
            width: 20px;
        }
        .qty-badge{
            background: linear-gradient(45deg,#36b9cc,#1cc88a);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }

        .price-badge{
            background: linear-gradient(45deg,#f6c23e,#ff7b00);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body class="body">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body">
                <h2  class="text-center title-text ">
                    Library For Student
                </h2>
                <button id="add" class="btn btn-success mb-3 float-end" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    + Add Book
                </button>
                <table class="table table-bordered table-hover text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $d)
                            <tr>
                                <td>{{$d['id']}}</td>
                                <td>{{$d['title']}}</td>
                                <td>{{$d['author']}}</td>
                                <td><span class="qty-badge">{{$d['qty']}}</span></td>
                                <td><span class="price-badge">${{$d['price']}}</span></td>
                                <td>
                                    <div class="img-box">
                                        <img src="{{$d['image']}}" class="product-img">
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#addProductModal" id="edit">Edit</button>
                                    <form action="{{ url('delete/'.$d['id']) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" 
                                            class="btn btn-danger"
                                            onclick="return confirm('Are you sure to delete?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="modal fade" id="addProductModal">
                    <div class="modal-dialog modal-lg modal-dialog-centered w-50">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">Add Product</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="form" action="{{url('insert')}}" method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                        @csrf
                                        <!-- @method('DELETE') -->
                                        <div class=" mb-3">
                                            <label>Title</label>
                                            <input type="text" name="title" id="title" class="form-control" placeholder="Enter Title...">
                                        </div>
                                        <div class=" mb-3">
                                            <label>Author</label>
                                            <input type="text" name="author" id="author" class="form-control" placeholder="Enter Author...">
                                        </div>
                                        <div class=" mb-3">
                                            <label>Qty</label>
                                            <input type="number" name="qty" id="qty" class="form-control" placeholder="Enter Qty...">
                                        </div>
                                        <div class="mb-3 ">
                                            <label>Price</label>
                                            <input type="text" name="price" id="price" class="form-control" placeholder="Enter Price...">
                                        </div>
                                        <div class=" mb-3">
                                            <label>Image</label>
                                            <input type="file" name="image" id="image" class="form-control" placeholder="Enter Image...">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success" id="save">Save</button>
                                        <button type="submit" class="btn btn-warning" id="update" >Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<script>
    $(document).ready(function(){
        $('#add').click(function(){
            $('#save').show();
            $('#update').hide();
            $('.modal-title').text('Add Product');
            $('#form').attr('action',`{{url('insert')}}`);
            $('#form')[0].reset();

        });
        $(document).on('click','#edit',function(){
            $('#save').hide();
            $('#update').show();
            $('.modal-title').text('Update Product');

            const row = $(this).closest('tr');
            const id = row.find('td:eq(0)').text().trim();
            const title = row.find('td:eq(1)').text().trim();
            const author = row.find('td:eq(2)').text().trim();
            const qty = row.find('td:eq(3)').text().trim();
            const price = row.find('td:eq(4)').text().trim().slice(1);


            $('#title').val(title)
            $('#author').val(author)
            $('#qty').val(qty)
            $('#price').val(price)

            // $('#form').attr('action',`{{url('update/${id}')}}`);
            $('#form').attr('action','/update/' + id);
        });
    });
</script>