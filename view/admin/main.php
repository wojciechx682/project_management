<div id="main">    

    <a href="projects.php" class="tile-link">
        <div id="projects" class="tile">
            <div id="projects-left">
                <i class="icon-th-large"></i>
            </div>
            <div id="projects-right">
                <div class="tile-title">Projects</div>
                <?php
                    // Liczba WSZYSTKICH projetków w systemie (admin)
                    query("SELECT COUNT(*) 
                           AS numberOfProjects 
                           FROM project", 
                           "displayNumberOfProjects", 
                           []);

                    // Liczba WSZYSTKICH tasków w systemie
                    query("SELECT COUNT(*) 
                           AS numberOfTasks 
                           FROM task", 
                           "displayNumberOfTasks", 
                           []);
                ?>
            </div>
        </div>
    </a>    

    <a href="teams.php" class="tile-link">
        <div id="teams" class="tile">
            <div id="teams-left">
                <i class="icon-adult"></i>
            </div>
            <div id="teams-right">
                <div class="tile-title">Teams</div>
                <?php
                    // Liczba WSZYSTKICH zespołów w systemie
                    query("SELECT COUNT(*) 
                           AS numberOfTeams
                           FROM team", 
                           "displayNumberOfTeams", 
                           []);

                    // Liczba unikalnych użytkowników przypisanych do jakiegokolwiek zespołu
                    query("SELECT COUNT(DISTINCT user_id) AS numberOfMembers
                           FROM team_user",
                           "displayNumberOfMembers",
                           []);
                ?>
            </div>
        </div>
    </a>

</div>