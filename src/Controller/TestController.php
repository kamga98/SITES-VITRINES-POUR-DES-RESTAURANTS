<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\NatureOfTheProductRepository;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use PDO; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;  
use Symfony\Component\Routing\Annotation\Route;
 
      
class TestController extends AbstractController
{   
   
    #[Route('/test', name: 'test', methods: ['GET'])]
    public function test(): Response
    {
       // return $this->render('test/index.html.twig');
        return $this->render('Hello world');
 
    }  
   
    /**     
     * @Route("/", name="home", methods={"GET"})
     */
    public function index(ProductRepository $productRepository, 
                         NatureOfTheProductRepository $natureOfTheProductRepository, 
                         PaginatorInterface $paginator,  
                         Request $request): Response
    {    
        
        //dd("Welcome to my house!!!!!!!!!!!!!!!!");  
                    
        // $pdo = new PDO(
        //     'mysql:host=127.0.0.1;dbname=sites_vitrines;charset=utf8',
        //     'root',
        //     ''
        // );      
  
        // $sql = "SELECT * FROM product";
        // $stmt = $pdo->query($sql);

        // $products = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // $products = $entityManager->createQueryBuilder()
        //             ->select('p')
        //             ->from(Product::class, 'p')
        //             ->getQuery()
        //             ->getResult();  

        // $products = $entityManager->getRepository(Product::class)
        //                           ->findAll();

        // $query = $entityManager->createQuery(
        //     'SELECT p FROM App\Entity\Product p'
        // );

        // $products = $query->getResult();
           
        // $conn = $entityManager->getConnection();

        // $sql = 'SELECT * FROM product';
        // $stmt = $conn->executeQuery($sql);
     
        // $products = $stmt->fetchAllAssociative();

        // return $this->render('test/index.html.twig');

     
        $all_the_products = $productRepository->findAll(); 
        $all_the_natures_of_products = $natureOfTheProductRepository->findAll(); 

        // dd($all_the_products, $all_the_natures_of_products); 
        
        /* Commentaire sur plusieurs lignes */  
  
        // Commentaires sur une seule ligne  
      
        /* ..............................................*/

        
        // dd($all_the_products);      
        // In the code below, the fourth line (9 in our case), represents the "number of products displayed per page - 1".
        // When we test with many data to understand the behavior of our application, we don't need the documentation to understand how it works.
        $products = $paginator->paginate(
            $all_the_products,      
            $request->query->getInt('page', 1),
            9          
        );     
            
        return $this->render('home/clothes.html.twig', [
            'products' => $products,
            'all_the_natures_of_products' => $all_the_natures_of_products,
                    
        ]);   
        
   
    }

    /**
     * @Route("/house", name="house", methods={"GET"})   
     */
    public function house(): Response  
    {
        return $this->render('test/index.html.twig');
    } 
    

}
