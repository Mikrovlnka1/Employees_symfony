<?php

namespace App\Database;

class StaticDatabase
{
    private $employees = array();
    private $accounts = array();

    public function __construct()
    {

        //Jan Novak
        $this->employees[0] = new Employee(1, "Jan", "Novák", "jan.novak@company.com", "+420773999111", new \DateTimeImmutable('1990-01-01'), "www.novakjenej.cz", "https://upload.wikimedia.org/wikipedia/commons/c/c3/Jackie_Chan_in_Kuala_Lumpur_2012.jpg", "Jan Novák je účetní s více než 10 lety zkušeností v oblasti financí. Vystudoval Vysokou školu ekonomickou v Praze, kde získal titul v oboru účetnictví. Pracoval ve dvou významných firmách, kde se zaměřoval na účetní procesy a zajištění souladu s předpisy. Kromě toho se aktivně účastní odborných školení, aby si udržel aktuální znalosti v oboru. Jan Novák je účetní s více než 10 lety zkušeností v oblasti financí. Vystudoval Vysokou školu ekonomickou v Praze, kde získal titul v oboru účetnictví. Pracoval ve dvou významných firmách, kde se zaměřoval na účetní procesy a zajištění souladu s předpisy. Kromě toho se aktivně účastní odborných školení, aby si udržel aktuální znalosti v oboru.", ["Účetní", "Skladník"], []);
        $this->accounts[0] = new Account(1, "Firemní email", "Username/password", null, $this->employees[0]);
        $this->accounts[1] = new Account(2, "Přístupová karta do budovy", "Karta", null, $this->employees[0]);
        $this->accounts[2] = new Account(3, "Systém ERP (Enterprise Resource Planning)", "Username/password", new \DateTimeImmutable('2024-12-12'), $this->employees[0]);
        $this->employees[0]->addAccount($this->accounts[0]);
        $this->employees[0]->addAccount($this->accounts[1]);
        $this->employees[0]->addAccount($this->accounts[2]);

        //Alfred Momik
        $this->employees[1] = new Employee(2, "Alfred", "Momík", "alfred.momik@company.com", "+420888999111", new \DateTimeImmutable('1992-03-01'), "www.momicek.cz", "https://www.sis.pitt.edu/mbsclass/hall_of_fame/images/stroustrup.jpg", "Alfred Momík je zkušený správce budov s více než 15 lety praxe v oblasti údržby a správy nemovitostí. Vystudoval technickou školu v Brně, kde získal diplom v oboru stavební technologie. Během své kariéry pracoval na několika významných projektech zaměřených na údržbu komerčních a rezidenčních budov. Jeho silné stránky zahrnují detailní znalosti v oblasti technických instalací a preventivní údržby. Alfred je známý svým pečlivým přístupem k detailům a schopností rychle reagovat na jakékoli technické problémy. Ve volném čase se věnuje kutilství a je vášnivým zahrádkářem. Aktivně se zapojuje do místní komunity, kde pořádá workshopy zaměřené na základní údržbu domácnosti a úspory energie.", ["Uklízeč"], []);
        $this->accounts[3] = new Account(4, "Školní email", "Username/password", null, $this->employees[1]);
        $this->accounts[4] = new Account(5, "Přístupová karta do budovy", "Karta", null, $this->employees[1]);
        $this->employees[1]->addAccount($this->accounts[3]);
        $this->employees[1]->addAccount($this->accounts[4]);

        //Bohuslav Tygr
        $this->employees[2] = new Employee(3, "Bohuslav", "Tygr", "bohuslav.tygr@company.com", "+420876987987", new \DateTimeImmutable('1993-03-01'), "www.tygrik.cz", "https://upload.wikimedia.org/wikipedia/commons/thumb/d/d1/Brendan_Eich_Mozilla_Foundation_official_photo.jpg/1200px-Brendan_Eich_Mozilla_Foundation_official_photo.jpg", "Bohuslav Tygr je uznávaný kuchař a gastronom s více než 20 lety zkušeností v oboru. Vystudoval prestižní gastronomickou školu v Praze, kde se specializoval na českou a mezinárodní kuchyni. Během své kariéry pracoval v několika špičkových restauracích v Evropě, kde získal cenné zkušenosti v moderní gastronomii. Bohuslav je známý svou vášní pro inovace v kuchyni a pravidelně experimentuje s novými technikami vaření. Jeho jídla jsou kombinací tradičních chutí a moderní prezentace. Kromě vaření se věnuje i školení mladých talentů a působí jako mentor v několika gastronomických soutěžích. Ve svém volném čase rád cestuje a objevuje nové kulinářské trendy.", ["Uklízeč", "Kuchař", "Starosta"], []);
        $this->accounts[5] = new Account(6, "Firemní email", "Username/password", null, $this->employees[2]);
        $this->employees[2]->addAccount($this->accounts[5]);


        //Severus Novak
        $this->employees[3] = new Employee(4, "Severus", "Novák", "severus.novak@company.com", "+420123456789", new \DateTimeImmutable('2002-08-22'), "www.voldemortjezlej.cz", "https://prod-images.tcm.com/Master-Profile-Images/TomCruise.41706.jpg", "Severus Novák je zkušený skladník s více než 12 lety praxe v oblasti logistiky a skladového hospodářství. Vystudoval střední školu technického zaměření, kde získal základy práce s moderními skladovými systémy a logistikou. Během své kariéry se Severus osvědčil jako spolehlivý pracovník, který dbá na efektivní správu zásob, přesné vychystávání zboží a optimalizaci skladových procesů. Má hluboké znalosti práce s vysokozdvižnými vozíky a je držitelem certifikátu pro jejich obsluhu. Jeho silnou stránkou je důslednost, organizace a schopnost řešit problémy v časově náročném prostředí.", ["Kurýr", "Skladník"], []);
        $this->accounts[6] = new Account(7, "Skladní email", "Username/password", null, $this->employees[3]);
        $this->accounts[7] = new Account(8, "Přístupová karta do skladu", "Karta", null, $this->employees[3]);
        $this->employees[3]->addAccount($this->accounts[6]);
        $this->employees[3]->addAccount($this->accounts[7]);


        //Alfred Vinci
        $this->employees[4] = new Employee(5, "Alfred", "Vinci", "alfred.vinci@company.com", "+420987654321", new \DateTimeImmutable('1999-09-09'), "www.haha.io", "https://hips.hearstapps.com/hmg-prod/images/portrait-of-leonardo-da-vinci-1452-1519-getty.jpg", "Alfred Vinci je zkušený IT specialista s více než 15 lety praxe v oblasti informačních technologií a správy systémů. Vystudoval informatiku na Univerzitě Karlově, kde získal hluboké znalosti v oblasti síťových technologií, správy serverů a kybernetické bezpečnosti. Během své kariéry pracoval na různých pozicích od správce sítí až po vedoucího IT oddělení. Jeho silné stránky zahrnují správu složitých IT infrastruktur, implementaci bezpečnostních opatření a optimalizaci firemních systémů.", ["Ajtak", "Sítař"], []);
        $this->accounts[8] = new Account(9, "Firemní email", "Username/password", null, $this->employees[4]);
        $this->accounts[9] = new Account(10, "Přístupová karta do serverové místnosti", "Karta", null, $this->employees[4]);
        $this->accounts[10] = new Account(11, "Admin VPN přístup", "Username/password", null, $this->employees[4]);
        $this->accounts[11] = new Account(12, "Dočasný přístup k databázovému serveru", "Username/password", new \DateTimeImmutable('2024-10-31'), $this->employees[4]);
        $this->employees[4]->addAccount($this->accounts[8]);
        $this->employees[4]->addAccount($this->accounts[9]);
        $this->employees[4]->addAccount($this->accounts[10]);
        $this->employees[4]->addAccount($this->accounts[11]);


        //Spytihněv Rys
        $this->employees[5] = new Employee(6, "Spytihněv", "Rys", "spytihnev.rys@company.com", "+420119118117", new \DateTimeImmutable('2000-11-09'), "www.rysicek.io", "https://variety.com/wp-content/uploads/2023/09/GettyImages-1490945319.jpg?w=1024", "Spytihněv Rys je profesionální recepční s více než 8 lety zkušeností v oblasti administrativní podpory a zákaznického servisu. Vystudoval obchodní akademii, kde získal pevné základy v komunikaci, organizaci a správě kanceláře. Během své kariéry působil v několika prestižních firmách, kde se staral o bezproblémový chod recepce, koordinaci návštěv, telefonní komunikaci a administrativní podporu vedení společnosti. Spytihněv je známý svým přátelským a profesionálním přístupem k návštěvám a kolegům. Má vynikající organizační schopnosti, díky kterým efektivně plánuje schůzky, zvládá různé úkoly najednou a udržuje pořádek v kanceláři. ", ["Recepční", "Operátor"], []);
        $this->accounts[12] = new Account(13, "Firemní email", "Username/password", null, $this->employees[5]);
        $this->accounts[13] = new Account(14, "Přístupová karta do Budovy a kuchyně", "Karta", null, $this->employees[5]);
        $this->employees[5]->addAccount($this->accounts[12]);
        $this->employees[5]->addAccount($this->accounts[13]);
    }

    public function getEmployees(): array //get all employees
    {
        return $this->employees;
    }

    public function getEmployee(int $id): ?Employee //get employee with specific id
    {
        foreach ($this->employees as $employee) {
            if ($employee->getId() === $id) {
                return $employee;
            }
        }
        return null;
    }

    /*public function getEmployeeAccounts(int $id): ?array // get all accounts of employee with this id.
    {
        $accounts_of_Employee = [];
        foreach ($this->accounts as $account) {
            if ($account->owner && $account->owner->getId() === $id) { //account has owner
                $accounts_of_Employee[] = $account;
            }
        }
        return $accounts_of_Employee;
    }*/


    public function getNewestEmployees(int $limit): array //get the newest employees based on createdAt attribute in Employee class
    {
        $emp = $this->getEmployees();
        usort($emp, function ($a, $b) {
            return $b->createdAt <=> $a->createdAt;
        });
        return array_slice($emp, 0, $limit);
    }
}