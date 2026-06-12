# web "UI" address:
http:/localhost
# commands to check new rows:
docker exec -it mysql mysql -uappuser -papppass appdb
SELECT * FROM Table1;
# commands for cleaning engine from containers(also delete BD)
docker compose down -v --rmi all
