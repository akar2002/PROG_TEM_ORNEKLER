import random
sayilar=[]
while True:
    say=random.randint(1,101)
    if say==39:
        break
    else:
        sayilar.append(say)
print(sayilar)