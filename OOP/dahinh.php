
<?php													
	class Animal {													
	    public function sound() {													
	        echo "Some generic animal sound\n";													
	    }													
	}													
														
	class Dog extends Animal {													
	    public function sound() {													
	        echo "Gâu gâu \n <br>";													
	    }													
	}													
														
	class Cat extends Animal {													
	    public function sound() {													
	        echo "Meo meo \n";													
	    }													
	}													
														
	// Demo đa hình													
	$animals = [													
	    new Dog(), 													
	    new Cat()													
	];													
														
	foreach ($animals as $a) {													
	    $a->sound(); // Gọi cùng 1 phương thức, nhưng hành vi khác nhau													
	}													
	?>													
									