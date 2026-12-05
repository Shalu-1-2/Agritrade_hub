package com.myproject.AgritradeHub.Repository;


import java.util.List;

import org.springframework.data.jpa.repository.JpaRepository;

import com.myproject.AgritradeHub.Model.AddProduct;
import com.myproject.AgritradeHub.Model.AddProduct.ProductStatus;

public interface ProductRepository extends JpaRepository<AddProduct, Long>{

	List<AddProduct> findAllByCategoryAndStatus(String category, ProductStatus available);


}
