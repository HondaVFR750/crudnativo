<?php
//escudo de seguridad si la clase ya fue cargada no la vuelvas a declarar
if(!class_exists('Employee')){
    class Employee{
        private $conn;

        public $idE, $fullname, $pos, $em, $hire;

        //el constructor
        public function __construct($db) {
            $this->conn = $db;
        }

        //metodo para ver los registros o datos de la base de datos
        public function getEmployee(){
            //crear la consulta
            $sql = "SELECT * FROM employees ORDER BY idEmployee DESC";
            return $this -> conn -> query($sql);//query se usa para consultas simples sin parametrso del usuario
        }

        //metodo captura solo el id de el datp para cuando sea necesario la edicion de solo ese dato en particular
        public function getIdEmployee(){
            //usar prepare para evitar SQL injection
            $sql = "SELECT * FROM employees WHERE idEmployee = ?";
            $stmt = $this -> conn -> prepare($sql);
            $stmt -> execute([$this -> idE]);
            return $stmt -> fetch(PDO::FETCH_ASSOC);
        }

        //metodo para registrar
        public function registerEmployees(){
            $sql ="INSERT INTO employees SET full_name = :fn, position=:ps, email=:em, hire_date=:hd, status=1";

            $stmt= $this -> conn -> prepare($sql);

            //vamos a vincular de manera segura datos (bind) - bindParam
            //bindParam(1,)

            return $stmt -> execute([
                ':fn' => $this -> fullname,
                ':ps' => $this -> pos,
                ':em' => $this -> email,
                ':hd' => $this -> hire,
            ]);
        }
        //metodo para actualizar
        public function updateEmployees(){
            $sql ="INSERT INTO employees SET full_name = :fn, position=:ps, email=:em, hire_date=:hd WHERE idEmployee = id";

            $stmt = $this -> conn -> prepare($sql);

            //vamos a vincular de manera segura datos (bind) - bindParam
            //bindParam(1,)

            return $stmt -> execute([
                ':fn' => $this -> fullname,
                ':ps' => $this -> pos,
                ':em' => $this -> email,
                ':hd' => $this -> hire,
                ':id' => $this -> idE,
            ]);
        }

        //metodo para cambiar el estasdo de activo a inactivo. el operador NOT invierte 1 a 0 y viceversa en MySQL

        public function toggleStatus(){
            $sql = "UPDATE employees SET status = NOT status WHERE idEmployee = ?";
            $stmt = $this -> conn -> prepare ($sql);
            return $stmt -> execute ([$this->idE]);
        }

        //metodo de borrar
            public function deleteEmployee(){
            $sql = "DELETE FROM  employees WHERE idEmployee = ?";
            $stmt = $this -> conn -> prepare ($sql);
            return $stmt -> execute ([$this->idE]);
        }
    }
}
?>