<?php
    // Define a Employee Class
    class Employee {
        public $name;
        public $id;
        public $manager;
        
        public function __construct($name, $id, $manager = null) {
            $this->name = $name;
            $this->id = $id;
            $this->manager = $manager;
        }
    }
    
    // Define a mock list
    // Level 1
    $ceo = new Employee("CEO", 1, null);
    // Level 2
    $e1 = new Employee("E1", 2, $ceo);
    // Level 3
    $e2 = new Employee("E2", 3, $e1);
    $e3 = new Employee("E3", 4, $e1);
    // Level 4
    $e4 = new Employee("E4", 5, $e2);
    $e5 = new Employee("E5", 6, $e2);
    $e6 = new Employee("E6", 7, $e3);
    
    $allEmployees = [$ceo, $e1, $e2, $e3, $e4, $e5, $e6];
    
    
    function getAllDirectReports($targetManager, $employeeList) {
        $directReports = [];
        
        foreach($employeeList as $employee) {
            if($employee->manager !== null && $employee->manager->id === $targetManager->id) {
                $directReports[] = $employee->name;
                $subReports = getAllDirectReports($employee, $employeeList);
                $directReports =  array_merge($directReports, $subReports);
            }
        }
        
        return $directReports;
    }
    
    echo "All reports for Employee 1\n";
    print_r(getAllDirectReports($e1, $allEmployees));
    
?>